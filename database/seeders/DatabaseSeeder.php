<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kecamatan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'SuperAdmin',
        ]);

        User::create([
            'nama' => 'Staff Operator',
            'email' => 'staff@example.com',
            'password' => Hash::make('password'),
            'role' => 'OperatorStaff',
        ]);

        $kecamatans = [
            'Menteng',
            'Tanah Abang',
            'Senen',
            'Gambir',
            'Kemayoran',
            'Sawah Besar',
            'Cempaka Putih',
            'Johar Baru'
        ];

        foreach ($kecamatans as $nama) {
            Kecamatan::create([
                'nama_kecamatan' => $nama
            ]);
        }
    }
}
