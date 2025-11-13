<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),
            'jabatan' => 'admin',
            'is_tugas' => false,
        ]);
        User::create([
            'name' => 'Karyawan 01',
            'email' => 'karyawan01@example.com',
            'password' => Hash::make('12345679'),
            'jabatan' => 'karyawan',
            'is_tugas' => false,
        ]);
        User::create([
            'name' => 'Karyawan 02',
            'email' => 'karyawan02@example.com',
            'password' => Hash::make('12345671'),
            'jabatan' => 'karyawan',
            'is_tugas' => false,
        ]);
        User::create([
            'name' => 'Karyawan 03',
            'email' => 'jawz09@example.com',
            'password' => Hash::make('12345672'),
            'jabatan' => 'karyawan',
            'is_tugas' => false,
        ]);
    }
}
