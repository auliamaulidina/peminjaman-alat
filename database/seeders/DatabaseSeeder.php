<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat user admin
        User::create([
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Buat user petugas
        User::create([
            'username' => 'petugas',
            'email' => 'petugas@petugas.com',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        // Buat user biasa
        User::create([
            'username' => 'user',
            'email' => 'user@user.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Buat kategori
        $kategori1 = Kategori::create([
            'nama_kategori' => 'Elektronik',
            'keterangan' => 'Peralatan elektronik',
        ]);

        $kategori2 = Kategori::create([
            'nama_kategori' => 'Olahraga',
            'keterangan' => 'Peralatan olahraga',
        ]);

        // Buat alat
        Alat::create([
            'id_kategori' => $kategori1->id_kategori,
            'nama_alat' => 'Laptop',
            'stok' => 5,
            'status' => 'tersedia',
        ]);

        Alat::create([
            'id_kategori' => $kategori1->id_kategori,
            'nama_alat' => 'Proyektor',
            'stok' => 3,
            'status' => 'tersedia',
        ]);

        Alat::create([
            'id_kategori' => $kategori2->id_kategori,
            'nama_alat' => 'Bola Basket',
            'stok' => 10,
            'status' => 'tersedia',
        ]);
    }
}