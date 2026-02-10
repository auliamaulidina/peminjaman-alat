<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
    'email' => 'admin@admin.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@petugas.com',
            'password' => Hash::make('tugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Peminjam',
            'email' => 'peminjam@peminjam.com',
            'password' => Hash::make('pinjem123'),
            'role' => 'peminjam',
        ]);
    }
}