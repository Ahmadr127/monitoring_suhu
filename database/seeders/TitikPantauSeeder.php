<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Unit;
use App\Models\Lokasi;
use App\Models\TitikPantau;

class TitikPantauSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_titik_pantau_unit')->truncate();
        DB::table('tbl_titik_pantau_lokasi')->truncate();
        DB::table('tbl_setting_unit_suhu')->truncate();
        DB::table('tbl_titik_pantau')->truncate();

        $masterForms = [
            [
                'name' => 'Pemantauan Suhu Ruangan dan Kelembapan',
                'params' => ['Suhu Ruangan', 'Kelembapan'],
                'unit_flags' => ['Laboratorium', 'Radiologi', 'CSSD', 'IGD', 'ICU', 'Vaksin', 'Rekam Medis', 'Farmasi', 'Isolasi', 'Laundry', 'Fisioterapi', 'Cafetaria', 'Gizi', 'Kamar operasi', 'IT', 'Rawat jalan', 'Rawat inap', 'Hemodialisa', 'Rehabilitasi medik'],
                'lokasi_flags' => [
                    'CSSD', 'Farmasi Rajal', 'Farmasi Ranap', 'Gizi', 'ICU', 'IGD', 'Ruang Isolasi', 'Isolasi ICU', 'Isolasi IGD', 'Kamar Operasi', 
                    'Laboratorium 1', 'Laundry', 'Radiologi 1', 'Rekam Medis', 'Server IT', 'Logistik Farmasi', 
                    'OK Mini', 'CSSD 2', 'CSSD 3', 'CSSD 4', 'Laboratorium 2', 'Radiologi 2', 'Radiologi 3', 
                    'Radiologi 4', 'Poli 12', 'Poli 13', 'Poli TB', 'Poli CAPD', 'Poli Vaksin', 'Hemodialisa', 
                    'Gudang Vaksin', 'Fisioterapi', 'Cafetaria ORCA'
                ]
            ],
            [
                'name' => 'Pemantauan Suhu Kulkas dan Ruangan',
                'params' => ['Suhu Kulkas', 'Suhu Ruangan'],
                'unit_flags' => ['Farmasi', 'Laboratorium', 'Rawat inap', 'Pelayanan Medik', 'Gizi', 'Gawat darurat', 'ICU', 'NICU', 'Kebidanan', 'Operasi', 'Vaksin', 'Hemodialisa', 'Rawat jalan', 'Kesehatan lingkungan', 'Cafetaria'],
                'lokasi_flags' => [
                    'Bayi Sehat', 'Cafetaria ORCA', 'Cluster 1 + Cluster 2', 'Cluster 3', 'Cluster 5', 'Cluster 7', 'Cluster 8', 
                    'Farmasi Rajal', 'Farmasi Ranap', 'Gizi', 'Hemodialisa', 'ICU', 'IGD', 'Kamar Bersalin', 
                    'Kamar Operasi', 'Laboratorium 1', 'NICU/PICU', 'Logistik Farmasi', 'OK Mini', 
                    'Laboratorium 2', 'Laboratorium 3', 'Laboratorium 4', 'TPS', 'Gudang Vaksin', 
                    'Poli 12', 'Poli 13', 'Poli TB', 'Poli CAPD', 'Poli Vaksin', 'Laboratorium 5',
                    'Isolasi ICU', 'Isolasi IGD', 'Ruang Isolasi'
                ]
            ],
            [
                'name' => 'Pemantauan Suhu dan Kelembapan Cafe',
                'params' => ['Suhu Chiller 1', 'Suhu Chiller 2', 'Suhu Freezer 1', 'Suhu Freezer 2', 'Suhu Kulkas 1', 'Suhu Kulkas 2', 'Suhu Kulkas 3'],
                'unit_flags' => ['Cafetaria'],
                'lokasi_flags' => ['Cafetaria ORCA']
            ],
            [
                'name' => 'Pemantauan Ruangan Gizi 1',
                'params' => ['Suhu Ruangan', 'Kelembapan', 'Suhu Chiller', 'Suhu Freezer'],
                'unit_flags' => ['gizi'],
                'lokasi_flags' => ['Gizi 1']
            ],
            [
                'name' => 'Pemantauan Ruangan Gizi 2',
                'params' => ['Suhu Ruangan', 'Kelembapan', 'Suhu Chiller 1', 'Suhu Chiller 2', 'Suhu Freezer 1', 'Suhu Freezer 2'],
                'unit_flags' => ['gizi'],
                'lokasi_flags' => ['Gizi 2']
            ],
            [
                'name' => 'Pemantauan Ruangan Gizi 3',
                'params' => ['Suhu Ruangan', 'Kelembapan'],
                'unit_flags' => ['gizi'],
                'lokasi_flags' => ['Gizi 3']
            ],
            [
                'name' => 'Pemantauan Ruangan Gizi 4',
                'params' => ['Suhu Ruangan', 'Kelembapan', 'Suhu Chiller 1', 'Suhu Chiller 2'],
                'unit_flags' => ['gizi'],
                'lokasi_flags' => ['Gizi 4']
            ],
            [
                'name' => 'Pemantauan Ruangan Gizi 5',
                'params' => ['Suhu Ruangan', 'Kelembapan', 'Suhu Chiller 1', 'Suhu Chiller 2', 'Suhu Freezer'],
                'unit_flags' => ['gizi'],
                'lokasi_flags' => ['Gizi 5']
            ],
        ];

        // Gather all units based on flags for mapping
        foreach ($masterForms as $form) {
            $unitIds = collect();
            if (in_array('ALL_RELEVANT', $form['unit_flags'] ?? [])) {
                 $unitIds = DB::table('tbl_unit')->pluck('id');
            } else {
                foreach ($form['unit_flags'] as $flag) {
                    $units = Unit::where('nama', 'LIKE', '%' . $flag . '%')->pluck('id');
                    $unitIds = $unitIds->merge($units);
                }
                // Add default units if specific keywords aren't fully covering the implicit assignments
                if ($form['name'] === 'Pemantauan Suhu Ruangan dan Kelembapan') {
                    // Penunjang Medik, Pelayanan Medik, Kesling
                    $additionalUnits = Unit::whereIn('id', [5, 49, 55])->pluck('id');
                    $unitIds = $unitIds->merge($additionalUnits);
                }
                if ($form['name'] === 'Pemantauan Suhu Kulkas') {
                    // Gawat darurat, Keperawatan dll
                    $additionalUnits = Unit::whereIn('id', [21, 53, 48, 47, 55])->pluck('id');
                    $unitIds = $unitIds->merge($additionalUnits);
                }
            }
            
            $unitIds = $unitIds->unique()->values()->all();

            // Make sure the primary Unit is valid - fall back to general one if needed
            $primaryUnitId = !empty($unitIds) ? $unitIds[0] : 1; 

            $lokasiIds = Lokasi::whereIn('nama_lokasi', $form['lokasi_flags'])->pluck('id')->toArray();

            $tp = TitikPantau::create([
                'nama_titik' => $form['name'],
                // We leave lokasi_id blank if we can or set to a primary one.
                // Depending on the constraint, we might need a dummy or the first one.
                // Assuming it's nullable or we can set it to the first found lokasi.
                'lokasi_id' => !empty($lokasiIds) ? $lokasiIds[0] : null,
                'unit_id' => $primaryUnitId
            ]);

            // Sync Many-to-Many Locations for Titik Pantau
            $tp->lokasies()->sync($lokasiIds);

            // Sync Parameters
            $paramIds = DB::table('tbl_parameter_suhu')->whereIn('nama', $form['params'])->pluck('id');
            $tp->parameters()->sync($paramIds);
        }
    }
}
