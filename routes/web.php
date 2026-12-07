<?php

use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\PerpusKeamananController;
use App\Http\Controllers\PerpusLaporanController;
use App\Http\Controllers\PerpusSirkulasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/perpus/login');
});

Route::prefix('perpus')->group(function () {
    // Pertemuan 14: Autentikasi & Role
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);
    Route::post('/logout', [PerpusAuthController::class, 'logout']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);

        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Buku</h1><p>Halo Pustakawan! Akses diterima.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Halo Anggota! Akses diterima.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });

    // Pertemuan 15: Halaman Web Konsumen RESTful API
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });

    // Pertemuan 16: Simulasi Error Handling & Debugging
    Route::get('/sirkulasi', [PerpusSirkulasiController::class, 'index']);
    Route::get('/sirkulasi/pinjam/{id}', [PerpusSirkulasiController::class, 'cekPinjam']);

    // Pertemuan 17: Laporan PDF, Excel & Cetak Langsung
    Route::get('/laporan', [PerpusLaporanController::class, 'index']);
    Route::get('/laporan/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/laporan/excel', [PerpusLaporanController::class, 'exportExcel']);

    // Pertemuan 19: Audit Keamanan Web (XSS & SQL Injection)
    Route::get('/audit-keamanan', [PerpusKeamananController::class, 'index']);
    Route::post('/audit-keamanan/ulasan', [PerpusKeamananController::class, 'simpanCatatan']);
});