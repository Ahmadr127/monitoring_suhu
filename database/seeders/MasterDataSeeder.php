<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\Menu;
use App\Models\Unit;
use App\Models\Lokasi;
use App\Models\Satuan;
use App\Models\TitikPantau;
use App\Models\ParameterSuhu;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles & Menus
        $this->seedRoles();
        
        // 2. Units
        $this->seedUnits();
        
        // 3. Locations
        $this->seedLocations();
        
        // 4. Satuans
        $this->seedSatuans();
        
        // 5. Parameters (must come before TitikPantaus so sync works)
        $this->seedParameters();

        // Titik Pantaus dipisah dan dijalankan secara manual melalui:
        // php artisan db:seed --class=TitikPantauSeeder

        $this->command->info('MasterDataSeeder: All master data seeded successfully.');
    }

    private function seedRoles(): void
    {
        $roles = [
            ['id' => 1, 'name' => 'Administrator'],
            ['id' => 5, 'name' => 'Presiden Komisaris'],
            ['id' => 6, 'name' => 'Direktur'],
            ['id' => 7, 'name' => 'Manager'],
            ['id' => 8, 'name' => 'Kepala Bidang'],
            ['id' => 9, 'name' => 'Kepala Unit'],
            ['id' => 10, 'name' => 'Supervisor'],
            ['id' => 11, 'name' => 'Penanggung Jawab'],
            ['id' => 12, 'name' => 'Ketua Tim'],
            ['id' => 13, 'name' => 'Pelaksana'],
            ['id' => 14, 'name' => 'Staff'],
        ];

        foreach ($roles as $role) {
            $role['slug'] = Str::slug($role['name']);
            DB::table('tbl_roles')->updateOrInsert(['id' => $role['id']], $role);
        }

        // Sync Menus to Ensure Table is Updated
        Menu::syncSystemMenus();
        $menus = Menu::getSystemMenus();

        // 1. All roles get Dashboard (1) & Data Suhu (2)
        $allRoles = Role::whereNotIn('id', [1, 5, 6])->get();
        foreach ($allRoles as $role) {
            $role->menus()->sync([1, 2]);
        }

        // 2. Management (Manager, Kabid, Kanit) get Master Data (3, 8, 11, 12)
        $managementRoles = Role::whereIn('id', [7, 8, 9])->get();
        foreach ($managementRoles as $role) {
            $role->menus()->syncWithoutDetaching([3, 8, 11, 12]);
        }

        // 3. Full Access for Administrator, Preskom, Direktur
        $fullAccessRoles = Role::whereIn('id', [1, 5, 6])->get();
        $allMenuIds = collect($menus)->pluck('id');
        foreach ($fullAccessRoles as $role) {
            $role->menus()->sync($allMenuIds);
        }
    }

    private function seedUnits(): void
    {
        $units = [
            ['id' => 1, 'nama' => 'Administrator'],
            ['id' => 2, 'nama' => 'Mutu'],
            ['id' => 3, 'nama' => 'PT. ASP'],
            ['id' => 4, 'nama' => 'Direktur'],
            ['id' => 5, 'nama' => 'Penunjang Medik'],
            ['id' => 6, 'nama' => 'Instalasi gizi'],
            ['id' => 7, 'nama' => 'Rumah tangga'],
            ['id' => 8, 'nama' => 'Admin umum & alih daya'],
            ['id' => 9, 'nama' => 'IPSRS'],
            ['id' => 10, 'nama' => 'Rawat jalan'],
            ['id' => 11, 'nama' => 'Instalasi laboratorium'],
            ['id' => 12, 'nama' => 'Transportasi & kurir'],
            ['id' => 13, 'nama' => 'NS 1'],
            ['id' => 14, 'nama' => 'NS 2'],
            ['id' => 15, 'nama' => 'NS 3'],
            ['id' => 16, 'nama' => 'NS 4'],
            ['id' => 17, 'nama' => 'NS 6'],
            ['id' => 18, 'nama' => 'NS 7'],
            ['id' => 19, 'nama' => 'NS 8'],
            ['id' => 20, 'nama' => 'ICU'],
            ['id' => 21, 'nama' => 'Instalasi gawat darurat'],
            ['id' => 22, 'nama' => 'KTKA'],
            ['id' => 23, 'nama' => 'Marketing'],
            ['id' => 24, 'nama' => 'Instalasi farmasi'],
            ['id' => 25, 'nama' => 'NICU & PICU'],
            ['id' => 26, 'nama' => 'IT'],
            ['id' => 27, 'nama' => 'Sekretariat'],
            ['id' => 28, 'nama' => 'MPP'],
            ['id' => 29, 'nama' => 'Casemix'],
            ['id' => 30, 'nama' => 'Kamar operasi'],
            ['id' => 31, 'nama' => 'Pengadaan umum'],
            ['id' => 32, 'nama' => 'Rehabilitasi medik'],
            ['id' => 33, 'nama' => 'Kasir'],
            ['id' => 34, 'nama' => 'Maintenance'],
            ['id' => 35, 'nama' => 'Dokter jaga'],
            ['id' => 36, 'nama' => 'Hemodialisa'],
            ['id' => 37, 'nama' => 'Instalasi radiologi'],
            ['id' => 38, 'nama' => 'PPI'],
            ['id' => 39, 'nama' => 'SDM'],
            ['id' => 40, 'nama' => 'Admission'],
            ['id' => 41, 'nama' => 'Perinatologi'],
            ['id' => 42, 'nama' => 'CSSD'],
            ['id' => 43, 'nama' => 'Akuntansi & pajak'],
            ['id' => 44, 'nama' => 'Rekam medis'],
            ['id' => 45, 'nama' => 'Instalasi kamar operasi'],
            ['id' => 46, 'nama' => 'Keuangan'],
            ['id' => 47, 'nama' => 'Kamar bersalin'],
            ['id' => 48, 'nama' => 'Rawat inap'],
            ['id' => 49, 'nama' => 'Kesehatan lingkungan'],
            ['id' => 50, 'nama' => 'Legal'],
            ['id' => 51, 'nama' => 'Logistik umum'],
            ['id' => 52, 'nama' => 'Duty officer'],
            ['id' => 53, 'nama' => 'Divisi keperawatan'],
            ['id' => 54, 'nama' => 'Laundry'],
            ['id' => 55, 'nama' => 'Pelayanan Medik'],
            ['id' => 56, 'nama' => 'Cafetaria'],
        ];

        foreach ($units as $unit) {
            $unit['slug'] = Str::slug($unit['nama']);
            DB::table('tbl_unit')->updateOrInsert(['id' => $unit['id']], $unit);
        }
    }

    private function seedLocations(): void
    {
        $lokasiUnitMap = [
            'Bayi Sehat' => 'Perinatologi',
            'CSSD' => 'CSSD',
            'CSSD 2' => 'CSSD',
            'CSSD 3' => 'CSSD',
            'CSSD 4' => 'CSSD',
            'Cafetaria ORCA' => 'Cafetaria',
            'Cluster 1 + Cluster 2' => 'NS 1',
            'Cluster 3' => 'NS 3',
            'Cluster 5' => 'Rawat inap',
            'Cluster 7' => 'NS 7',
            'Cluster 8' => 'NS 8',
            'Farmasi Rajal' => 'Instalasi farmasi',
            'Farmasi Ranap' => 'Instalasi farmasi',
            'Fisioterapi' => 'Rehabilitasi medik',
            'Gizi' => 'Instalasi gizi',
            'Gizi 1' => 'Instalasi gizi',
            'Gizi 2' => 'Instalasi gizi',
            'Gizi 3' => 'Instalasi gizi',
            'Gizi 4' => 'Instalasi gizi',
            'Gizi 5' => 'Instalasi gizi',
            'Gudang Vaksin' => 'Instalasi farmasi',
            'Hemodialisa' => 'Hemodialisa',
            'ICU' => 'ICU',
            'Ruang Isolasi' => 'Rawat inap',
            'Isolasi ICU' => 'ICU',
            'Isolasi IGD' => 'Instalasi gawat darurat',
            'Kamar Bersalin' => 'Kamar bersalin',
            'Kamar Operasi' => 'Kamar operasi',
            'Laboratorium 1' => 'Instalasi laboratorium',
            'Laboratorium 2' => 'Instalasi laboratorium',
            'Laboratorium 3' => 'Instalasi laboratorium',
            'Laboratorium 4' => 'Instalasi laboratorium',
            'Laboratorium 5' => 'Instalasi laboratorium',
            'Laundry' => 'Laundry',
            'Logistik Farmasi' => 'Instalasi farmasi',
            'NICU/PICU' => 'NICU & PICU',
            'OK Mini' => 'Kamar operasi',
            'Poli 12' => 'Rawat jalan',
            'Poli 13' => 'Rawat jalan',
            'Poli CAPD' => 'Rawat jalan',
            'Poli TB' => 'Rawat jalan',
            'Poli Vaksin' => 'Rawat jalan',
            'Radiologi 1' => 'Instalasi radiologi',
            'Radiologi 2' => 'Instalasi radiologi',
            'Radiologi 3' => 'Instalasi radiologi',
            'Radiologi 4' => 'Instalasi radiologi',
            'Rekam Medis' => 'Rekam medis',
            'Server IT' => 'IT',
            'TPS' => 'Kesehatan lingkungan'
        ];

        DB::table('tbl_lokasi_unit')->truncate();

        foreach ($lokasiUnitMap as $namaLokasi => $namaUnit) {
            $lokasi = Lokasi::firstOrCreate(['nama_lokasi' => $namaLokasi]);
            $unit = Unit::where('nama', $namaUnit)->first();
            if ($unit) {
                $lokasi->units()->syncWithoutDetaching([$unit->id]);
            }
        }
    }

    private function seedSatuans(): void
    {
        $satuans = [
            ['nama_satuan' => '°C'],
            ['nama_satuan' => '%'],
        ];

        foreach ($satuans as $satuan) {
            DB::table('tbl_satuans')->updateOrInsert(['nama_satuan' => $satuan['nama_satuan']], $satuan);
        }
    }

    private function seedParameters(): void
    {
        $parameters = [
            ['nama' => 'Suhu Ruangan', 'satuan' => '°C', 'standar_min' => 18, 'standar_max' => 25],
            ['nama' => 'Kelembapan', 'satuan' => '%', 'standar_min' => 35, 'standar_max' => 60],
            ['nama' => 'Suhu Kulkas', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
            ['nama' => 'Suhu Chiller', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
            ['nama' => 'Suhu Freezer', 'satuan' => '°C', 'standar_min' => -25, 'standar_max' => -15],
            ['nama' => 'Suhu Chiller 1', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
            ['nama' => 'Suhu Chiller 2', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
            ['nama' => 'Suhu Freezer 1', 'satuan' => '°C', 'standar_min' => -25, 'standar_max' => -15],
            ['nama' => 'Suhu Freezer 2', 'satuan' => '°C', 'standar_min' => -25, 'standar_max' => -15],
            ['nama' => 'Suhu Kulkas 1', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
            ['nama' => 'Suhu Kulkas 2', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
            ['nama' => 'Suhu Kulkas 3', 'satuan' => '°C', 'standar_min' => 2, 'standar_max' => 8],
        ];

        foreach ($parameters as $parameter) {
            DB::table('tbl_parameter_suhu')->updateOrInsert(['nama' => $parameter['nama']], $parameter);
        }
    }
}
