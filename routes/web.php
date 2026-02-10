<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;

// Halaman yang bisa diakses semua orang (belum login)
Route::get('/', function () {
    return view('welcome');
});
// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/', function () {

    return redirect()->route('login');
});

// Halaman khusus ADMIN
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return 'Ini Halaman Admin Dashboard';
    });
});

// Halaman khusus PETUGAS
Route::middleware(['role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', function () {
        return 'Ini Halaman Petugas Dashboard';
    });
});

// Halaman khusus USER
Route::middleware(['role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return 'Ini Halaman User Dashboard';
    });
});

// Halaman yang bisa diakses ADMIN dan PETUGAS
Route::middleware(['role:admin,petugas'])->group(function () {
    Route::get('/laporan', function () {
        return 'Ini Halaman Laporan (Admin & Petugas)';
    });
});