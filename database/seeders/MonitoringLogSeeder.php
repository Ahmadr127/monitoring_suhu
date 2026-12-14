<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LogMonitoring;
use App\Models\DetailMonitoring;
use App\Models\SettingUnitSuhu;
use App\Models\ParameterSuhu;
use App\Models\TitikPantau;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MonitoringLogSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data lama
        DB::table('tbl_detail_monitoring')->delete();
        DB::table('tbl_log_monitoring')->delete();

        // Ambil semua titik pantau beserta parameternya
        $allTitik = TitikPantau::with('settings.parameterSuhu')->get();

        if ($allTitik->isEmpty()) {
            $this->command->warn('Tidak ada Titik Pantau. Pastikan TitikPantauSeeder & ParameterSeeder sudah dijalankan.');
            return;
        }

        // Rentang waktu: 1 Januari - Hari ini (April 2026)
        $startDate = Carbon::create(2026, 1, 1);
        $endDate   = Carbon::yesterday();

        $this->command->info("Seeding data dummy dari {$startDate->format('d M Y')} sampai {$endDate->format('d M Y')}...");

        foreach ($allTitik as $titik) {
            $paramSettings = $titik->settings;
            if ($paramSettings->isEmpty()) continue;

            // Ambil semua lokasi yang terhubung ke titik pantau ini via pivot tbl_titik_pantau_lokasi
            $lokasiIds = DB::table('tbl_titik_pantau_lokasi')
                ->where('titik_pantau_id', $titik->id)
                ->pluck('lokasi_id')
                ->toArray();

            // Jika tidak ada lokasi terdaftar, gunakan null sebagai fallback
            if (empty($lokasiIds)) {
                $lokasiIds = [null];
            }

            $this->command->info("  → Memproses: {$titik->nama_titik} - " . count($lokasiIds) . " lokasi");

            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
                // Simulasi data kosong (5% bolong per hari)
                if (rand(1, 100) <= 5) continue;

                foreach ($lokasiIds as $lokasiId) {
                    foreach (['pagi', 'sore'] as $waktu) {
                        // Simulasi shift bolong (3%)
                        if (rand(1, 100) <= 3) continue;

                        $actualUnitId = $lokasiId ? 
                            (DB::table('tbl_lokasi_unit')->where('lokasi_id', $lokasiId)->value('unit_id') ?: $titik->unit_id) : 
                            $titik->unit_id;

                        $logId = DB::table('tbl_log_monitoring')->insertGetId([
                            'titik_pantau_id' => $titik->id,
                            'lokasi_id'       => $lokasiId,
                            'unit_id'         => $actualUnitId,
                            'tanggal'         => $date->toDateString(),
                            'waktu'           => $waktu,
                            'created_at'      => now(),
                            'updated_at'      => now(),
                        ]);

                        $details = [];
                        foreach ($paramSettings as $setting) {
                            $param = $setting->parameterSuhu;
                            if (!$param) continue;

                            $details[] = [
                                'log_monitoring_id' => $logId,
                                'parameter_suhu_id' => $param->id,
                                'nilai'             => $this->generateValue($param->nama),
                                'created_at'        => now(),
                                'updated_at'        => now(),
                            ];
                        }
                        
                        if (!empty($details)) {
                            DB::table('tbl_detail_monitoring')->insert($details);
                        }
                    }
                }
            }
        }

        $this->command->info('✓ MonitoringLogSeeder selesai! Dashboard kini penuh data per lokasi.');
    }

    /**
     * Generate realistic values based on parameter name
     */
    private function generateValue(string $nama): float
    {
        $n = strtolower($nama);

        // Standard: 35.0 - 60.0 % (Occasional high/low)
        if (str_contains($n, 'kelembapan')) {
            return round(rand(300, 650) / 10, 1); 
        }

        // Standard: 18.0 - 25.0 °C
        if (str_contains($n, 'ruangan')) {
            return round(rand(170, 270) / 10, 1); 
        }

        // Standard: -25.0 - -15.0 °C
        if (str_contains($n, 'freezer')) {
            return round(rand(-270, -130) / 10, 1); 
        }

        // Standard: 2.0 - 8.0 °C
        if (str_contains($n, 'chiller') || str_contains($n, 'kulkas')) {
            return round(rand(10, 90) / 10, 1); 
        }

        return round(rand(150, 300) / 10, 1);
    }
}
