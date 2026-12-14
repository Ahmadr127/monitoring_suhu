<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\SettingUnitSuhu;
use App\Models\ParameterSuhu;
use App\Models\LogMonitoring;
use App\Models\DetailMonitoring;
use Illuminate\Support\Facades\DB;

class DataSuhuController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $user_unit_id = $user->unit_id;
        $roleId = $user->role_id;
        $highLevelRoles = [1, 5, 6]; // Administrator, Presiden Komisaris, Direktur
        
        $selectedTitikId = $request->input('titik_pantau_id');
        $selectedLokasiId = $request->input('lokasi_id');

        // 1. Fetch available Titik Pantau (Forms) based on Roles
        if (in_array($roleId, $highLevelRoles)) {
            $titikPantaus = \App\Models\TitikPantau::with('lokasies')->has('lokasies')->has('settings')->orderBy('nama_titik', 'asc')->get();
        } else {
            $titikPantaus = \App\Models\TitikPantau::with(['lokasies' => function($q) use ($user_unit_id) {
                $q->whereHas('units', function($sq) use ($user_unit_id) {
                    $sq->where('tbl_unit.id', $user_unit_id);
                });
            }])->whereHas('lokasies.units', function($sq) use ($user_unit_id) {
                $sq->where('tbl_unit.id', $user_unit_id);
            })->has('settings')->orderBy('nama_titik', 'asc')->get();
        }

        // Determine active Titik Pantau
        $validTitik = $titikPantaus->firstWhere('id', $selectedTitikId);
        if (!$validTitik && $titikPantaus->isNotEmpty()) {
            $validTitik = $titikPantaus->first();
            $selectedTitikId = $validTitik->id;
        }

        // 2. Fetch Lokasi based on the active Titik Pantau
        $allLokasies = collect();
        if ($validTitik) {
            $lokQuery = $validTitik->lokasies()->orderBy('nama_lokasi', 'asc');
            if (!in_array($roleId, $highLevelRoles)) {
                $lokQuery->whereHas('units', function($sq) use ($user_unit_id) {
                    $sq->where('tbl_unit.id', $user_unit_id);
                });
            }
            $allLokasies = $lokQuery->get();
        }

        // Determine active Lokasi
        $validLokasi = $allLokasies->firstWhere('id', $selectedLokasiId);
        if (!$validLokasi && $allLokasies->isNotEmpty()) {
            $selectedLokasiId = $allLokasies->first()->id;
        }

        $monthName = $request->input('month', date('m'));
        $yearName = $request->input('year', date('Y'));
        
        $yearsList = \App\Models\LogMonitoring::distinct()
            ->selectRaw('EXTRACT(YEAR FROM tanggal) as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        $yearsList = array_map('intval', $yearsList);
        if (!in_array((int)date('Y'), $yearsList)) array_unshift($yearsList, (int)date('Y'));

        $daysInM = Carbon::createFromDate((int)$yearName, (int)$monthName, 1)->daysInMonth;
        $emptyDates = [];
        $emptyStatus = [];
        $todayS = date('Y-m-d');
        for ($i = 1; $i <= $daysInM; $i++) {
            $d = Carbon::createFromDate((int)$yearName, (int)$monthName, $i)->format('Y-m-d');
            $emptyDates[] = $d;
            $emptyStatus[$d] = [
                'color' => ($d == $todayS) ? 'bg-primary border-primary text-white' : 'bg-secondary text-muted border',
                'isToday' => ($d == $todayS)
            ];
        }

        if (!$selectedTitikId) {
            $viewData = [
                'month' => $monthName,
                'year' => $yearName,
                'dates' => $emptyDates,
                'paginatedParams' => null,
                'selectedUnitId' => $user_unit_id,
                'selectedTitikId' => null,
                'titikPantaus' => collect(),
                'calendarStatuses' => $emptyStatus,
                'tableData' => [],
                'todayStr' => date('Y-m-d'),
                'selectedDateStr' => $request->input('date', date('Y-m-d')),
                'selectedDateFormatted' => Carbon::parse($request->input('date', date('Y-m-d')))->translatedFormat('d F Y'),
                'units' => collect(),
                'roleId' => $roleId,
                'yearsList' => $yearsList,
                'allLokasies' => $allLokasies,
                'selectedLokasiId' => $selectedLokasiId
            ];

            if ($request->ajax()) {
                return view('menu.data-suhu.partials._table', $viewData);
            }

            return view('menu.data-suhu.index', $viewData);
        }

        // 3. Informational only (We don't need all units assigned as users should only save to their own)
        $units = \App\Models\Unit::where('id', $user_unit_id)->get();
        $selectedUnitId = $user_unit_id; // Default to user unit for recording

        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // Dynamic Year List
        $existingYears = LogMonitoring::distinct()
            ->selectRaw('EXTRACT(YEAR FROM tanggal) as year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        $yearsList = array_map('intval', $existingYears);
        if (!in_array((int)date('Y'), $yearsList)) {
            array_unshift($yearsList, (int)date('Y'));
        }

        $daysInMonth = Carbon::createFromDate((int)$year, (int)$month, 1)->daysInMonth;
        $dates = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dates[] = Carbon::createFromDate((int)$year, (int)$month, $i)->format('Y-m-d');
        }

        // Get ALL parameters assigned to THIS SPECIFIC Location for calendar calculation
        $allParameters = SettingUnitSuhu::where('titik_pantau_id', $selectedTitikId)->get();
        $totalReqParams = count($allParameters);
        
        // Fetch logs for THIS SPECIFIC Location
        $logsQuery = LogMonitoring::with('details')
                    ->where('titik_pantau_id', $selectedTitikId)
                    ->where('lokasi_id', $selectedLokasiId)
                    ->whereMonth('tanggal', (int)$month)
                    ->whereYear('tanggal', (int)$year);

        // Security/Visibility: Regular units only see their own logs
        if (!in_array($roleId, $highLevelRoles)) {
            $logsQuery->where('unit_id', $user_unit_id);
        }

        $logs = $logsQuery->get();
                    
        $calendarStatuses = [];
        $selectedDateStr = $request->input('date', date('Y-m-d'));
        $todayStr = date('Y-m-d');

        $selectedDateFormatted = Carbon::parse($selectedDateStr)->translatedFormat('d F Y');

        foreach ($dates as $date) {
            $calendarStatuses[$date] = [
                'color' => 'bg-secondary text-muted border', 
                'style' => '',
                'isToday' => false,
                'isSelected' => ($date == $selectedDateStr)
            ];

            $isToday = ($date == $todayStr);
            $isSelected = ($date == $selectedDateStr);
            $isPast = Carbon::parse($date)->isBefore(Carbon::today());
            
            if ($isToday) {
                $calendarStatuses[$date]['color'] = 'bg-primary border-primary text-white';
                $calendarStatuses[$date]['isToday'] = true;
            }

            $logsForDate = $logs->filter(function($log) use ($date) {
                return Carbon::parse($log->tanggal)->format('Y-m-d') === $date;
            });
            $pagiLogs = $logsForDate->where('waktu', 'pagi')->first();
            $soreLogs = $logsForDate->where('waktu', 'sore')->first();
            
            $filledPagi = $pagiLogs ? $pagiLogs->details->count() : 0;
            $filledSore = $soreLogs ? $soreLogs->details->count() : 0;
            $totalFilled = $filledPagi + $filledSore;
            $expectedTotal = $totalReqParams * 2;
            
            if ($expectedTotal > 0) {
                if ($totalFilled >= $expectedTotal) {
                    $calendarStatuses[$date]['color'] = $isToday ? 'bg-primary border-primary text-white' : 'bg-success border-success text-white';
                } elseif ($totalFilled > 0 && $totalFilled < $expectedTotal) {
                    if (!$isToday) {
                        $calendarStatuses[$date]['color'] = 'text-dark border-0 shadow-sm';
                        $calendarStatuses[$date]['style'] = 'background-color: #ffd60a !important;'; 
                    }
                } elseif ($totalFilled == 0 && $isPast) {
                    $calendarStatuses[$date]['color'] = 'text-white border-0';
                    $calendarStatuses[$date]['style'] = 'background-color: #d90429 !important;';
                }
            }

            if ($isSelected && !$isToday) {
                $calendarStatuses[$date]['style'] .= ' box-shadow: 0 0 0 3px rgba(94, 114, 228, 0.5) !important;';
            }
        }

        $selectedLogs = $logs->filter(function($log) use ($selectedDateStr) {
            return Carbon::parse($log->tanggal)->format('Y-m-d') === $selectedDateStr;
        });
        $logPagiSelected = $selectedLogs->where('waktu', 'pagi')->first();
        $logSoreSelected = $selectedLogs->where('waktu', 'sore')->first();
        
        $paginatedParams = SettingUnitSuhu::with('parameterSuhu')
                                     ->where('titik_pantau_id', $selectedTitikId)
                                     ->orderBy('id', 'asc')
                                     ->paginate(10)
                                     ->appends($request->all());
        
        $tableData = [];
        foreach ($paginatedParams as $param) {
            $p_id = $param->parameter_suhu_id;
            $valPagi = '-';
            $valSore = '-';
            
            if ($logPagiSelected) {
                $detail = $logPagiSelected->details->where('parameter_suhu_id', $p_id)->first();
                if ($detail) $valPagi = (float) $detail->nilai;
            }
            if ($logSoreSelected) {
                $detail = $logSoreSelected->details->where('parameter_suhu_id', $p_id)->first();
                if ($detail) $valSore = (float) $detail->nilai;
            }
            
            $status = 'Belum Terisi';
            $statusColor = 'danger';
            if ($valPagi !== '-' && $valSore !== '-') {
                $status = 'Terisi';
                $statusColor = 'success';
            } elseif ($valPagi !== '-' || $valSore !== '-') {
                $status = 'Belum Lengkap';
                $statusColor = 'warning';
            }
            
            $tableData[] = [
                'id' => $p_id,
                'nama' => $param->parameterSuhu->nama,
                'satuan' => $param->parameterSuhu->satuan,
                'standar_min' => $param->parameterSuhu->standar_min,
                'standar_max' => $param->parameterSuhu->standar_max,
                'pagi' => $valPagi,
                'sore' => $valSore,
                'status' => $status,
                'statusColor' => $statusColor,
            ];
        }

        if ($request->ajax()) {
            return view('menu.data-suhu.partials._table', compact(
                'month', 'year', 'dates', 'paginatedParams', 'selectedUnitId', 'selectedTitikId',
                'titikPantaus', 'calendarStatuses', 'tableData', 'todayStr', 'units', 'roleId', 'yearsList',
                'allLokasies', 'selectedLokasiId', 'selectedDateStr', 'selectedDateFormatted'
            ));
        }

        return view('menu.data-suhu.index', compact(
            'month', 'year', 'dates', 'paginatedParams', 'selectedUnitId', 'selectedTitikId',
            'titikPantaus', 'calendarStatuses', 'tableData', 'todayStr', 'units', 'roleId', 'yearsList',
            'allLokasies', 'selectedLokasiId', 'selectedDateStr', 'selectedDateFormatted'
        ));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'titik_pantau_id' => 'required|exists:tbl_titik_pantau,id',
            'lokasi_id' => 'required|exists:tbl_master_lokasi,id',
            'parameter_suhu_id' => 'required|exists:tbl_parameter_suhu,id',
            'suhu_pagi' => 'nullable|numeric',
            'suhu_sore' => 'nullable|numeric',
            'tanggal' => 'nullable|date|before_or_equal:today',
        ]);

        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $titik_pantau_id = $request->titik_pantau_id;
        $lokasi_id = $request->lokasi_id;
        $param_id = $request->parameter_suhu_id;

        DB::beginTransaction();
        try {
            $isGlobal = in_array((int)$user->role_id, [1, 5, 6]);
            $unit_id = $request->unit_id;
            
            // For Admins or if unit_id is missing, find it from location assignment
            if ($isGlobal || !$unit_id) {
                $foundUnitId = DB::table('tbl_lokasi_unit')->where('lokasi_id', $lokasi_id)->value('unit_id');
                $unit_id = $foundUnitId ?: ($unit_id ?: $user->unit_id);
            }

            // Handle Pagi
            if ($request->filled('suhu_pagi')) {
                $logPagi = LogMonitoring::firstOrCreate([
                    'unit_id' => $unit_id,
                    'titik_pantau_id' => $titik_pantau_id,
                    'lokasi_id' => $lokasi_id,
                    'tanggal' => $tanggal,
                    'waktu' => 'pagi'
                ]);
                DetailMonitoring::updateOrCreate(
                    ['log_monitoring_id' => $logPagi->id, 'parameter_suhu_id' => $param_id],
                    ['nilai' => $request->suhu_pagi]
                );
            } else {
                $logPagi = LogMonitoring::where('unit_id', $unit_id)
                                        ->where('titik_pantau_id', $titik_pantau_id)
                                        ->where('lokasi_id', $lokasi_id)
                                        ->where('tanggal', $tanggal)
                                        ->where('waktu', 'pagi')
                                        ->first();
                if ($logPagi) {
                    DetailMonitoring::where('log_monitoring_id', $logPagi->id)->where('parameter_suhu_id', $param_id)->delete();
                }
            }

            // Handle Sore
            if ($request->filled('suhu_sore')) {
                $logSore = LogMonitoring::firstOrCreate([
                    'unit_id' => $unit_id,
                    'titik_pantau_id' => $titik_pantau_id,
                    'lokasi_id' => $lokasi_id,
                    'tanggal' => $tanggal,
                    'waktu' => 'sore'
                ]);
                DetailMonitoring::updateOrCreate(
                    ['log_monitoring_id' => $logSore->id, 'parameter_suhu_id' => $param_id],
                    ['nilai' => $request->suhu_sore]
                );
            } else {
                $logSore = LogMonitoring::where('unit_id', $unit_id)
                                        ->where('titik_pantau_id', $titik_pantau_id)
                                        ->where('lokasi_id', $lokasi_id)
                                        ->where('tanggal', $tanggal)
                                        ->where('waktu', 'sore')
                                        ->first();
                if ($logSore) {
                    DetailMonitoring::where('log_monitoring_id', $logSore->id)->where('parameter_suhu_id', $param_id)->delete();
                }
            }
            
            DB::commit();
            return back()->with('success', 'Data suhu berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan data suhu. ' . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        $request->validate([
            'titik_pantau_id' => 'required|exists:tbl_titik_pantau,id',
            'lokasi_id' => 'required|exists:tbl_master_lokasi,id',
            'tanggal' => 'nullable|date',
        ]);
        
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $titik_pantau_id = $request->titik_pantau_id;
        $lokasi_id = $request->lokasi_id;
        $param_id = $id;

        // Security: ONLY admins can delete
        if (!in_array(auth()->user()->role_id, [1, 5, 6])) {
            return back()->with('error', 'Hanya administrator yang diperbolehkan menghapus data.');
        }

        DB::beginTransaction();
        try {
            $logs = LogMonitoring::where('titik_pantau_id', $titik_pantau_id)
                                ->where('lokasi_id', $lokasi_id)
                                ->where('tanggal', $tanggal)
                                ->get();
            foreach ($logs as $log) {
                DetailMonitoring::where('log_monitoring_id', $log->id)->where('parameter_suhu_id', $param_id)->delete();
            }
            DB::commit();
            return back()->with('success', 'Data suhu berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus data suhu.');
        }
    }

    public function getDetailByDate(Request $request, $date)
    {
        $titik_pantau_id = $request->input('titik_pantau_id');
        $unit_id = $request->input('unit_id');
        if (!$titik_pantau_id) return response()->json([]);

        $parameters = SettingUnitSuhu::with('parameterSuhu')->where('titik_pantau_id', $titik_pantau_id)->get();
        // AJAX Method for Kalender Detail
        $logsQuery = LogMonitoring::with(['details.parameterSuhu'])
                    ->where('titik_pantau_id', $titik_pantau_id)
                    ->where('lokasi_id', $request->lokasi_id)
                    ->whereDate('tanggal', $date);

        if (!in_array(auth()->user()->role_id, [1, 5, 6])) {
            $logsQuery->where('unit_id', auth()->user()->unit_id);
        }

        $logs = $logsQuery->get();
        $logPagi = $logs->where('waktu', 'pagi')->first();
        $logSore = $logs->where('waktu', 'sore')->first();
        
        $data = [];
        foreach ($parameters as $param) {
            $p_id = $param->parameter_suhu_id;
            $valPagi = '-';
            $valSore = '-';
            
            if ($logPagi) {
                $detail = $logPagi->details->where('parameter_suhu_id', $p_id)->first();
                if ($detail) $valPagi = (float) $detail->nilai;
            }
            if ($logSore) {
                $detail = $logSore->details->where('parameter_suhu_id', $p_id)->first();
                if ($detail) $valSore = (float) $detail->nilai;
            }
            
            $data[] = [
                'id' => $param->parameter_suhu_id,
                'nama' => $param->parameterSuhu->nama,
                'satuan' => $param->parameterSuhu->satuan,
                'standar_min' => $param->parameterSuhu->standar_min,
                'standar_max' => $param->parameterSuhu->standar_max,
                'pagi' => $valPagi,
                'sore' => $valSore,
            ];
        }
        
        return response()->json($data);
    }

    public function storeInline(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'titik_pantau_id' => 'required|exists:tbl_titik_pantau,id',
            'lokasi_id' => 'required|exists:tbl_master_lokasi,id',
            'parameter_suhu_id' => 'required|exists:tbl_parameter_suhu,id',
            'waktu' => 'required|in:pagi,sore',
            'nilai' => 'required|numeric',
            'unit_id' => 'nullable|exists:tbl_unit,id'
        ]);

        $isGlobal = in_array((int)$user->role_id, [1, 5, 6]);
        $unit_id = $request->input('unit_id');

        // For Admins or if unit_id is missing, find it from location assignment
        if ($isGlobal || !$unit_id) {
            $foundUnitId = DB::table('tbl_lokasi_unit')->where('lokasi_id', $request->lokasi_id)->value('unit_id');
            $unit_id = $foundUnitId ?: ($unit_id ?: $user->unit_id);
        }

        DB::beginTransaction();
        try {
            $log = LogMonitoring::firstOrCreate([
                'unit_id' => $unit_id,
                'titik_pantau_id' => $request->titik_pantau_id,
                'lokasi_id' => $request->lokasi_id,
                'tanggal' => $request->tanggal,
                'waktu' => $request->waktu
            ]);

            DetailMonitoring::updateOrCreate(
                ['log_monitoring_id' => $log->id, 'parameter_suhu_id' => $request->parameter_suhu_id],
                ['nilai' => $request->nilai]
            );

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data suhu berhasil disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan data.'], 500);
        }
    }
}
