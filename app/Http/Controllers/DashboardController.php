<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\SettingUnitSuhu;
use App\Models\LogMonitoring;
use App\Models\DetailMonitoring;
use App\Models\Unit;
use App\Models\ParameterSuhu;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $roleId = $user->role_id;
        
        $currentMonth = (int) date('m');
        $currentYear = (int) date('Y');
        
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // Filter units: Only those that have monitoring points (Titik Pantau) assigned
        // Since unit access is now determined via locations assigned to Titik Pantau:
        $assignedUnitIds = DB::table('tbl_titik_pantau_lokasi')
            ->join('tbl_lokasi_unit', 'tbl_titik_pantau_lokasi.lokasi_id', '=', 'tbl_lokasi_unit.lokasi_id')
            ->distinct()
            ->pluck('tbl_lokasi_unit.unit_id')
            ->toArray();
        
        $allTitikPantaus = [];
        $titikPantaus    = [];
        if (in_array((int)$roleId, [1, 5, 6])) {
            $allTitik = \App\Models\TitikPantau::with(['lokasies.units'])->orderBy('nama_titik', 'asc')->get();
            $grouped  = [];
            foreach ($allTitik as $titik) {
                $sortedLokasies = $titik->lokasies->sortBy('nama_lokasi');
                foreach ($sortedLokasies as $lok) {
                    $grouped[$titik->nama_titik][] = [
                        'titik_pantau_id' => $titik->id,
                        'lokasi_id' => $lok->id,
                        'lokasi_nama' => $lok->nama_lokasi,
                        'unit_id' => $lok->units->first()?->id ?? $user->unit_id
                    ];
                }
            }
            ksort($grouped);
            $allTitikPantaus = $grouped;
            $defaultTitikId  = $allTitik->first()?->id;
        } else {
            $allTitik = \App\Models\TitikPantau::with(['lokasies' => function($q) use ($user) {
                $q->whereHas('units', function($sq) use ($user) {
                    $sq->where('tbl_unit.id', $user->unit_id);
                });
            }])->whereHas('lokasies.units', function($q) use ($user) {
                $q->where('tbl_unit.id', $user->unit_id);
            })->distinct()->orderBy('nama_titik', 'asc')->get();
            foreach ($allTitik as $titik) {
                $sortedLokasies = $titik->lokasies->sortBy('nama_lokasi');
                foreach ($sortedLokasies as $lok) {
                    $titikPantaus[] = [
                        'titik_pantau_id' => $titik->id,
                        'lokasi_id' => $lok->id,
                        'lokasi_nama' => $lok->nama_lokasi,
                        'unit_id' => $user->unit_id,
                        'titik_nama' => $titik->nama_titik
                    ];
                }
            }
            $defaultTitikId = $allTitik->first()?->id;
        }

        // Years filter: Current year + any years in logs
        $logYears   = LogMonitoring::selectRaw('EXTRACT(YEAR FROM tanggal) as year')->distinct()->pluck('year')->toArray();
        $daftarTahun = collect($logYears)->push((int)date('Y'))->unique()->sortDesc()->values()->all();

        // Determine $defaultUnitId for stats
        $defaultUnitId = null;
        if ($defaultTitikId) {
            if (in_array((int)$roleId, [1, 5, 6])) {
                $tp = \App\Models\TitikPantau::with('lokasies.units')->find($defaultTitikId);
                $defaultUnitId = $tp?->lokasies->first()?->units->first()?->id ?? $tp?->unit_id;
            } else {
                $defaultUnitId = $user->unit_id;
            }
        }

        // Initial Stats for Cards (Monthly)
        $stats = $this->calculateDetailedStats($currentMonth, $currentYear, $defaultUnitId, $roleId);

        return view('menu.dashboard.index', compact(
            'roleId', 'months', 'currentMonth', 'currentYear',
            'daftarTahun', 'titikPantaus', 'allTitikPantaus', 'defaultTitikId', 'stats'
        ));
    }

    public function getChartData(Request $request)
    {
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;
        $chartImages = json_decode($request->charts, true);
        $tempFiles = []; // Track files for cleanup
        $titikId = $request->input('titik_pantau_id');
        $unitId = $request->input('unit_id');
        $lokasiId = $request->input('lokasi_id');
        
        $user = Auth::user();
        $userRoleId = (int) $user->role_id;
        $globalRoles = [1, 5, 6];

        // If no titration ID provided, try to find defaults
        if (!$titikId || !$unitId) {
            if (in_array($userRoleId, $globalRoles)) {
                if (!$titikId) {
                    $tp = \App\Models\TitikPantau::with(['lokasies.units'])->first();
                    $titikId = $tp?->id;
                    $lokasiId = $tp?->lokasies->first()?->id;
                }
                if (!$unitId && $lokasiId) {
                    $unitId = DB::table('tbl_lokasi_unit')->where('lokasi_id', $lokasiId)->value('unit_id');
                }
                $unitId = $unitId ?: $user->unit_id;
            } else {
                $tp = \App\Models\TitikPantau::with(['lokasies' => function($q) use ($user) {
                    $q->whereHas('units', function($sq) use ($user) {
                        $sq->where('tbl_unit.id', $user->unit_id);
                    });
                }])->whereHas('lokasies.units', function($q) use ($user) {
                    $q->where('tbl_unit.id', $user->unit_id);
                })->first();
                $titikId = $tp?->id;
                $unitId = $user->unit_id;
                $lokasiId = $tp?->lokasies->first()?->id;
            }
        }

        // Security: If not admin, verify that the titration point belongs to user's unit
        if ($titikId && !in_array($userRoleId, $globalRoles)) {
            // Can access if the location belongs to the unit
            $isValid = DB::table('tbl_lokasi_unit')
                        ->where('lokasi_id', $lokasiId)
                        ->where('unit_id', $user->unit_id)
                        ->exists();
            if (!$isValid) return response()->json($json ?? ['indikators' => [], 'stats' => [], 'titik_pantaus' => []]);

            // Override unitId for non-admins to completely prevent cross-unit access
            $unitId = $user->unit_id;
        }

        $json = [
            'indikators' => [],
            'stats' => [],
            'titik_pantaus' => [] // Return this for dynamic UI update
        ];

        // Fetch stats for the requested month/unit
        $json['stats'] = $this->calculateDetailedStats($bulan, $tahun, $unitId, $userRoleId);

        if (!$titikId) return response()->json($json);

        // Fetch location details to get unit name for the chart label
        $targetTitik = \App\Models\TitikPantau::with(['unit', 'lokasi'])->find($titikId);
        if (!$targetTitik) return response()->json($json);

        $query = SettingUnitSuhu::with('parameterSuhu')
                        ->where('titik_pantau_id', $titikId);
        
        if ($request->input('limit') === 'all') {
            $paginatedParams = $query->get();
        } else {
            $paginatedParams = $query->orderBy('id', 'asc')->paginate(6)->appends($request->all());
            if ($paginatedParams->isNotEmpty()) {
                $json['pagination'] = (string) $paginatedParams->links();
            }
        }

        if ($paginatedParams->isEmpty()) return response()->json($json);

        $daysInMonth = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;

        // Fetch logs for THIS specific location
        $logsQuery = LogMonitoring::with('details')
                    ->where('titik_pantau_id', $titikId)
                    ->where('unit_id', $unitId)
                    ->whereMonth('tanggal', $bulan)
                    ->whereYear('tanggal', $tahun);
        if ($lokasiId) {
            $logsQuery->where('lokasi_id', $lokasiId);
        }
        $logs = $logsQuery->get();
                    
        foreach ($paginatedParams as $param) {
            $p_id = $param->parameter_suhu_id;
            $nama = $param->parameterSuhu->nama;
            $satuan = $param->parameterSuhu->satuan;
            
            $pagiArr = [];
            $soreArr = [];
            
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                
                $logsForDate = $logs->where('tanggal', $dateStr);
                $logPagi = $logsForDate->where('waktu', 'pagi')->first();
                $logSore = $logsForDate->where('waktu', 'sore')->first();
                
                $valPagi = null;
                $valSore = null;
                
                if ($logPagi) {
                    $detail = $logPagi->details->where('parameter_suhu_id', $p_id)->first();
                    if ($detail) $valPagi = (float) $detail->nilai;
                }
                if ($logSore) {
                    $detail = $logSore->details->where('parameter_suhu_id', $p_id)->first();
                    if ($detail) $valSore = (float) $detail->nilai;
                }
                
                $pagiArr[] = $valPagi;
                $soreArr[] = $valSore;
            }
            
            $lokasiName = 'N/A';
            if ($lokasiId) {
                $lokData = \App\Models\Lokasi::find($lokasiId);
                if ($lokData) $lokasiName = $lokData->nama_lokasi;
            }

            $json['indikators'][] = [
                'id' => $p_id,
                'nama' => $nama,
                'satuan' => $satuan,
                'pagi' => $pagiArr,
                'sore' => $soreArr,
                'lokasi' => $lokasiName,
                'units'  => ($lokData && $lokData->units) ? $lokData->units->pluck('nama')->implode(', ') : 'N/A',
                'standar_min' => $param->parameterSuhu->standar_min,
                'standar_max' => $param->parameterSuhu->standar_max
            ];
        }

        return response()->json($json);
    }

    private function calculateDetailedStats($bulan = null, $tahun = null, $unitId = null, $roleId = null)
    {
        $bulan = $bulan ?: (int)date('m');
        $tahun = $tahun ?: (int)date('Y');
        
        $globalRoles = [1, 5, 6];
        $isGlobal = in_array((int)$roleId, $globalRoles);

        $daysInMonth = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;
        $todayStr = Carbon::today()->toDateString();
        $isCurrentMonth = ($bulan == (int)date('m') && $tahun == (int)date('Y'));
        $maxDay = $isCurrentMonth ? (int)date('d') : $daysInMonth;

        if ($isGlobal) {
            // --- AGGREGATE STATS FOR ADMIN/DIRECTOR/PRESKOM ---
            $totalPoints = \App\Models\TitikPantau::count();

            $assignedUnitIds = DB::table('tbl_titik_pantau_lokasi')
                ->join('tbl_lokasi_unit', 'tbl_titik_pantau_lokasi.lokasi_id', '=', 'tbl_lokasi_unit.lokasi_id')
                ->distinct()
                ->pluck('tbl_lokasi_unit.unit_id')
                ->toArray();
            
            // Pre-fetch all logs for the month in one query to avoid N+1
            $allLogsMonth = DB::table('tbl_log_monitoring')
                ->join('tbl_detail_monitoring', 'tbl_log_monitoring.id', '=', 'tbl_detail_monitoring.log_monitoring_id')
                ->whereMonth('tbl_log_monitoring.tanggal', $bulan)
                ->whereYear('tbl_log_monitoring.tanggal', $tahun)
                ->select(
                    'tbl_log_monitoring.unit_id',
                    'tbl_log_monitoring.titik_pantau_id',
                    'tbl_log_monitoring.lokasi_id',
                    'tbl_log_monitoring.tanggal',
                    'tbl_log_monitoring.waktu',
                    'tbl_detail_monitoring.parameter_suhu_id',
                    'tbl_detail_monitoring.nilai'
                )
                ->get()
                ->groupBy(['unit_id', 'titik_pantau_id', 'lokasi_id', 'tanggal', 'waktu']);

            $pagiBelumCount = 0;
            $soreBelumCount = 0;
            $listBelumPagi = [];
            $listBelumSore = [];
            $listMelebihiStandar = [];

            foreach ($assignedUnitIds as $uid) {
                $unitName = DB::table('tbl_unit')->where('id', $uid)->value('nama');

                $tpLocations = DB::table('tbl_lokasi_unit')
                    ->join('tbl_titik_pantau_lokasi', 'tbl_lokasi_unit.lokasi_id', '=', 'tbl_titik_pantau_lokasi.lokasi_id')
                    ->join('tbl_titik_pantau', 'tbl_titik_pantau_lokasi.titik_pantau_id', '=', 'tbl_titik_pantau.id')
                    ->join('tbl_master_lokasi', 'tbl_lokasi_unit.lokasi_id', '=', 'tbl_master_lokasi.id')
                    ->where('tbl_lokasi_unit.unit_id', $uid)
                    ->select('tbl_titik_pantau.id as tp_id', 'tbl_titik_pantau.nama_titik', 'tbl_master_lokasi.nama_lokasi', 'tbl_master_lokasi.id as lok_id')
                    ->get();

                foreach ($tpLocations as $tpl) {
                    $reqParams = SettingUnitSuhu::with('parameterSuhu')
                        ->where('titik_pantau_id', $tpl->tp_id)
                        ->get();

                    if ($reqParams->isEmpty()) continue;

                    for ($d = 1; $d <= $maxDay; $d++) {
                        $dateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                        $isToday = ($dateStr === $todayStr);
                        $isSoreTime = (int)date('H') >= 13;

                        $pagiData = collect($allLogsMonth->get($uid)?->get($tpl->tp_id)?->get($tpl->lok_id)?->get($dateStr)?->get('pagi') ?? []);
                        $soreData = collect($allLogsMonth->get($uid)?->get($tpl->tp_id)?->get($tpl->lok_id)?->get($dateStr)?->get('sore') ?? []);

                        // Check Morning
                        $filledPagi = $pagiData->pluck('parameter_suhu_id')->toArray();
                        $missingPagi = [];
                        $outOfBounds = [];

                        foreach ($reqParams as $rp) {
                            $ps = $rp->parameterSuhu;
                            if (!in_array($ps->id, $filledPagi)) {
                                $missingPagi[] = $ps->nama;
                            } else {
                                $nilai = (float) $pagiData->firstWhere('parameter_suhu_id', $ps->id)->nilai;
                                $isOB = false;
                                if (!is_null($ps->standar_min) && $nilai < $ps->standar_min) $isOB = true;
                                if (!is_null($ps->standar_max) && $nilai > $ps->standar_max) $isOB = true;
                                if ($isOB) {
                                    $outOfBounds[] = [
                                        'nama' => $ps->nama,
                                        'standar' => ($ps->standar_min ?? '-') . ' - ' . ($ps->standar_max ?? '-') . ' ' . $ps->satuan,
                                        'nilai' => $nilai,
                                        'satuan' => $ps->satuan,
                                        'waktu' => 'Pagi'
                                    ];
                                }
                            }
                        }
                        if (!empty($missingPagi)) {
                            $listBelumPagi[] = [
                                'tanggal' => Carbon::parse($dateStr)->translatedFormat('d F Y'),
                                'form' => $tpl->nama_titik,
                                'lokasi' => $tpl->nama_lokasi,
                                'parameter' => implode(', ', $missingPagi)
                            ];
                        }

                        // Check Evening
                        if (!$isToday || $isSoreTime) {
                            $filledSore = $soreData->pluck('parameter_suhu_id')->toArray();
                            $missingSore = [];
                            foreach ($reqParams as $rp) {
                                $ps = $rp->parameterSuhu;
                                if (!in_array($ps->id, $filledSore)) {
                                    $missingSore[] = $ps->nama;
                                } else {
                                    $nilaiS = (float) $soreData->firstWhere('parameter_suhu_id', $ps->id)->nilai;
                                    $isOBS = false;
                                    if (!is_null($ps->standar_min) && $nilaiS < $ps->standar_min) $isOBS = true;
                                    if (!is_null($ps->standar_max) && $nilaiS > $ps->standar_max) $isOBS = true;
                                if ($isOBS) {
                                    $outOfBounds[] = [
                                        'nama' => $ps->nama,
                                        'standar' => ($ps->standar_min ?? '-') . ' - ' . ($ps->standar_max ?? '-') . ' ' . $ps->satuan,
                                        'nilai' => $nilaiS,
                                        'satuan' => $ps->satuan,
                                        'waktu' => 'Sore'
                                    ];
                                }
                                }
                            }
                            if (!empty($missingSore)) {
                                $listBelumSore[] = [
                                    'tanggal' => Carbon::parse($dateStr)->translatedFormat('d F Y'),
                                    'form' => $tpl->nama_titik,
                                    'lokasi' => $tpl->nama_lokasi,
                                    'parameter' => implode(', ', $missingSore)
                                ];
                            }
                        }

                        // We record out of bounds for the entire month so admins can catch any anomalies
                        // Or wait, let's just record it for all days they are looking at in the month filter.
                        if (!empty($outOfBounds)) {
                            $listMelebihiStandar[] = [
                                'tanggal' => Carbon::parse($dateStr)->translatedFormat('d F Y'),
                                'form' => $tpl->nama_titik,
                                'lokasi' => $tpl->nama_lokasi,
                                'parameter_details' => $outOfBounds
                            ];
                        }
                    }
                }
            }

            // --- AGGREGATE SUMMARY FOR THE FRONTEND ---
            $summarizeList = function($list, $isAbnormal = false) {
                $grouped = [];
                foreach ($list as $item) {
                    $key = $item['form'] . '|' . $item['lokasi'];
                    if (!isset($grouped[$key])) {
                        $grouped[$key] = [
                            'form'   => $item['form'],
                            'lokasi' => $item['lokasi'],
                            'count'  => 0,
                            'details' => []
                        ];
                    }
                    $grouped[$key]['count']++;
                    
                    if ($isAbnormal) {
                        $grouped[$key]['details'][] = [
                            'tanggal'           => $item['tanggal'],
                            'parameter_details' => $item['parameter_details']
                        ];
                    } else {
                        $grouped[$key]['details'][] = [
                            'tanggal'   => $item['tanggal'],
                            'parameter' => $item['parameter']
                        ];
                    }
                }
                
                // Sort by count DESC
                $result = array_values($grouped);
                usort($result, function($a, $b) {
                    return $b['count'] <=> $a['count'];
                });
                
                return $result;
            };

            $summaryPagi = $summarizeList($listBelumPagi);
            $summarySore = $summarizeList($listBelumSore);
            $summaryMelebihi = $summarizeList($listMelebihiStandar, true);

            return [
                'is_global'      => true,
                'total_suhu'     => $totalPoints,
                'status_pagi'    => count($summaryPagi),
                'status_sore'    => count($summarySore),
                'total_user'     => Unit::count(),
                'unit_name'      => 'Seluruh Unit Sistem',
                'list_belum_pagi' => $summaryPagi,
                'list_belum_sore' => $summarySore,
                'list_melebihi_standar' => $summaryMelebihi,
                'status_melebihi' => count($summaryMelebihi),
                'is_sore_time' => (int)date('H') >= 13
            ];
        }

        // --- UNIT-SPECIFIC STATS FOR REGULAR USERS ---
        if (!$unitId) {
             return [
                'is_global' => false,
                'total_suhu' => 0,
                'status_pagi' => 'Belum',
                'status_sore' => 'Belum',
                'total_user' => 0,
                'unit_name' => 'Unit Tidak Ditemukan',
                'list_melebihi_standar' => [],
                'status_melebihi' => 0,
                'is_sore_time' => (int)date('H') >= 13
            ];
        }

        $totalPoints = DB::table('tbl_titik_pantau_lokasi')
            ->join('tbl_lokasi_unit', 'tbl_titik_pantau_lokasi.lokasi_id', '=', 'tbl_lokasi_unit.lokasi_id')
            ->where('tbl_lokasi_unit.unit_id', $unitId)
            ->count('tbl_titik_pantau_lokasi.titik_pantau_id');

        // Pre-fetch logs for this unit
        $unitLogsMonth = DB::table('tbl_log_monitoring')
            ->join('tbl_detail_monitoring', 'tbl_log_monitoring.id', '=', 'tbl_detail_monitoring.log_monitoring_id')
            ->where('tbl_log_monitoring.unit_id', $unitId)
            ->whereMonth('tbl_log_monitoring.tanggal', $bulan)
            ->whereYear('tbl_log_monitoring.tanggal', $tahun)
            ->select('tbl_log_monitoring.tanggal', 'tbl_log_monitoring.waktu', 'tbl_detail_monitoring.id as detail_id')
            ->get()
            ->groupBy(['tanggal', 'waktu']);

        // For unit, "Belum" if ANY mandatory entry for the month is missing
        $isPagiComplete = true;
        $isSoreComplete = true;

        $tpIds = DB::table('tbl_lokasi_unit')
            ->join('tbl_titik_pantau_lokasi', 'tbl_lokasi_unit.lokasi_id', '=', 'tbl_titik_pantau_lokasi.lokasi_id')
            ->where('tbl_lokasi_unit.unit_id', $unitId)
            ->pluck('tbl_titik_pantau_lokasi.titik_pantau_id');
            
        $reqCountTotal = SettingUnitSuhu::whereIn('titik_pantau_id', $tpIds)->count();

        if ($reqCountTotal > 0) {
            if ($isCurrentMonth) {
                // FOR UNIT: Current month only checks TODAY's status (Requested: "per hari ini")
                $isSoreTime = (int)date('H') >= 13;
                
                $fPagi = $unitLogsMonth->get($todayStr)?->get('pagi')?->count() ?? 0;
                if ($fPagi < $reqCountTotal) $isPagiComplete = false;

                $fSore = $unitLogsMonth->get($todayStr)?->get('sore')?->count() ?? 0;
                if ($isSoreTime) {
                    if ($fSore < $reqCountTotal) $isSoreComplete = false;
                } else {
                    // Before sore time: Complete if filled, otherwise we don't mark as incomplete for status purposes
                    if ($fSore < $reqCountTotal) {
                        // Not yet time and not filled: not 'incomplete' in a warning sense, but definitely not 'Sudah' yet either.
                        // However, to align with banner which SHOWS 'Lengkap' before 1 PM if Pagi is done,
                        // and cards which show 'Sudah'/'Belum' strings:
                        $isSoreComplete = false; 
                    } else {
                        $isSoreComplete = true;
                    }
                }
            } else {
                // Past months: Check entire month (Full month audit)
                for ($d = 1; $d <= $maxDay; $d++) {
                    $dateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                    $fPagi = $unitLogsMonth->get($dateStr)?->get('pagi')?->count() ?? 0;
                    if ($fPagi < $reqCountTotal) $isPagiComplete = false;

                    $fSore = $unitLogsMonth->get($dateStr)?->get('sore')?->count() ?? 0;
                    if ($fSore < $reqCountTotal) $isSoreComplete = false;

                    if (!$isPagiComplete && !$isSoreComplete) break;
                }
            }
        }

        return [
            'is_global' => false,
            'total_suhu' => $unitLogsMonth->get($todayStr)?->flatten(1)->count() ?? 0,
            'status_pagi' => $isPagiComplete ? 'Sudah' : 'Belum',
            'status_sore' => $isSoreComplete ? 'Sudah' : 'Belum',
            'is_sore_time' => (int)date('H') >= 13,
            'total_user' => \App\Models\User::where('unit_id', $unitId)->count(),
            'unit_name' => Unit::find($unitId)?->nama ?? 'Unknown',
            'list_melebihi_standar' => [],
            'status_melebihi' => 0
        ];
    }

    public function exportPdf(Request $request)
    {
        $bulan = (int)$request->input('bulan', date('m'));
        $tahun = (int)$request->input('tahun', date('Y'));
        $titikId = $request->input('titik_pantau_id');
        $unitId = $request->input('unit_id');
        $lokasiId = $request->input('lokasi_id');
        $chartImagesRaw = $request->input('charts'); // Base64 images JSON
        $chartImages = $chartImagesRaw ? json_decode($chartImagesRaw, true) : [];

        $user = Auth::user();
        $userRoleId = (int)$user->role_id;
        $globalRoles = [1, 5, 6];

        if (!$titikId || !$unitId) {
            if (in_array($userRoleId, $globalRoles)) {
                $tp = \App\Models\TitikPantau::with(['lokasies.units'])->first();
                $titikId = $tp?->id;
                $lokasiId = $tp?->lokasies->first()?->id;
                $unitId = $tp?->lokasies->first()?->units->first()?->id ?? $user->unit_id;
            } else {
                $tp = \App\Models\TitikPantau::with(['lokasies' => function ($q) use ($user) {
                    $q->whereHas('units', function ($sq) use ($user) {
                        $sq->where('tbl_unit.id', $user->unit_id);
                    });
                }])->whereHas('lokasies.units', function ($q) use ($user) {
                    $q->where('tbl_unit.id', $user->unit_id);
                })->first();
                $titikId = $tp?->id;
                $unitId = $user->unit_id;
                $lokasiId = $tp?->lokasies->first()?->id;
            }
        }

        // Fetch Data similarly to getChartData but for all parameters on one page
        $params = SettingUnitSuhu::with('parameterSuhu')
            ->where('titik_pantau_id', $titikId)
            ->get();

        $daysInMonth = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;
        $logsQuery = LogMonitoring::with('details')
            ->where('titik_pantau_id', $titikId)
            ->where('unit_id', $unitId)
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);
        if ($lokasiId) {
            $logsQuery->where('lokasi_id', $lokasiId);
        }
        $allLogs = $logsQuery->get();

        $data = [];
        $tempFiles = []; // Track files for cleanup

        foreach ($params as $param) {
            $p_id = $param->parameter_suhu_id;
            $pagiArr = [];
            $soreArr = [];
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $dateStr = sprintf('%04d-%02d-%02d', $tahun, $bulan, $d);
                $logsForDate = $allLogs->where('tanggal', $dateStr);
                $logPagi = $logsForDate->where('waktu', 'pagi')->first();
                $logSore = $logsForDate->where('waktu', 'sore')->first();

                $valPagi = $logPagi ? $logPagi->details->where('parameter_suhu_id', $p_id)->first()?->nilai : '-';
                $valSore = $logSore ? $logSore->details->where('parameter_suhu_id', $p_id)->first()?->nilai : '-';

                if ($valPagi !== '-' && is_numeric($valPagi)) $valPagi = (float) $valPagi;
                if ($valSore !== '-' && is_numeric($valSore)) $valSore = (float) $valSore;

                $pagiArr[$d] = $valPagi;
                $soreArr[$d] = $valSore;
            }

            // Handle Chart Image - Save to temporary file to avoid GD dependency for data URIs
            $chartPath = null;
            $base64Image = $chartImages[$p_id] ?? null;
            if ($base64Image && str_contains($base64Image, ';base64,')) {
                try {
                    $imageData = explode(';base64,', $base64Image);
                    $format = str_contains($imageData[0], 'jpeg') ? 'jpg' : (str_contains($imageData[0], 'png') ? 'png' : 'unknown');
                    // \Log::info("PDF Export Chart Format: " . $format); // UNCOMMENT if needed to check logs
                    
                    $decodedImage = base64_decode($imageData[1]);
                    
                    $tempDir = storage_path('app/public/temp_charts');
                    if (!File::exists($tempDir)) File::makeDirectory($tempDir, 0755, true);
                    
                    $fileName = 'chart_' . $p_id . '_' . Str::random(10) . '.jpg';
                    $chartPath = $tempDir . '/' . $fileName;
                    File::put($chartPath, $decodedImage);
                    
                    // Store for cleanup
                    $tempFiles[] = $chartPath;
                } catch (\Exception $e) {
                    $chartPath = null;
                }
            }

            $data[] = [
                'parameter' => $param->parameterSuhu->nama,
                'satuan' => $param->parameterSuhu->satuan,
                'standar_min' => $param->parameterSuhu->standar_min,
                'standar_max' => $param->parameterSuhu->standar_max,
                'pagi' => $pagiArr,
                'sore' => $soreArr,
                'chart_image' => $chartPath // Use local path instead of base64
            ];
        }

        $titikName = \App\Models\TitikPantau::find($titikId)?->nama_titik ?? 'N/A';
        $lokasiName = \App\Models\Lokasi::find($lokasiId)?->nama_lokasi ?? 'N/A';
        $unitName = \App\Models\Unit::find($unitId)?->nama ?? 'N/A';
        $bulanName = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ][$bulan];

        try {
            $pdf = Pdf::loadView('menu.dashboard.export-pdf', compact(
                'data', 'daysInMonth', 'bulanName', 'tahun', 'titikName', 'lokasiName', 'unitName'
            ))->setPaper('a4', 'landscape');

            return $pdf->stream("Monitoring_Suhu_{$unitName}_{$bulanName}_{$tahun}.pdf");
        } finally {
            // Cleanup temporary files
            foreach ($tempFiles as $file) {
                if (File::exists($file)) File::delete($file);
            }
        }
    }
}
