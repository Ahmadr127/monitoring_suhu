<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@azra.com',
                'password' => Hash::make('admin123'),
                'role_id' => 1,
                'unit_id' => 1,
            ],
            [
                'name' => 'Presiden Komisaris',
                'username' => 'komisaris',
                'email' => 'komisaris@azra.com',
                'password' => Hash::make('rsazra'),
                'role_id' => 5,
                'unit_id' => 3, // PT. ASP
            ],
            [
                'name' => 'Direktur Utama',
                'username' => 'direktur',
                'email' => 'direktur@azra.com',
                'password' => Hash::make('rsazra'),
                'role_id' => 6,
                'unit_id' => 4, // Direktur
            ],
            [
                'name' => 'Staff Gizi',
                'username' => 'gizi',
                'email' => 'gizi@azra.com',
                'password' => Hash::make('rsazra'),
                'role_id' => 14,
                'unit_id' => 6, // Instalasi Gizi
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['username' => $u['username']], $u);
        }
    }
}
