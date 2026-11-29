<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusPeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerpusLaporanController;

Route::get('/', function () {
    return view('welcome');
});

// ===== Pertemuan 13: Latihan =====
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// ===== Pertemuan 13: Tugas =====
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

// ===== Pertemuan 14: Latihan =====
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// ===== Pertemuan 14, 15, 16: Tugas Perpustakaan =====
Route::prefix('perpus')->group(function () {
    // Bisa diakses tanpa login
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);
    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    // Wajib login
    Route::get('/dashboard', [PerpusAuthController::class, 'dashboard'])->middleware('auth');
    Route::post('/logout', [PerpusAuthController::class, 'logout'])->middleware('auth');

    // Wajib login + role tertentu
    Route::get('/kelola-buku', [PerpusAuthController::class, 'kelolaBuku'])->middleware(['auth', 'role:pustakawan']);
    Route::get('/pinjam-buku', [PerpusAuthController::class, 'pinjamBuku'])->middleware(['auth', 'role:anggota']);

    // Pertemuan 15 Tugas: halaman konsumen RESTful API katalog buku
    Route::get('/katalog-api', function () {
        return view('perpus_katalog_api');
    });

    // Pertemuan 16 Tugas: simulasi peminjaman (error handling)
    Route::get('/peminjaman', [PerpusPeminjamanController::class, 'index']);
    Route::post('/peminjaman/{id}', [PerpusPeminjamanController::class, 'pinjam']);

    // Pertemuan 17 Tugas: modul laporan & export data koleksi buku
    Route::prefix('laporan')->group(function () {
        Route::get('/', [PerpusLaporanController::class, 'index']);
        Route::get('/pdf', [PerpusLaporanController::class, 'exportPdf']);
        Route::get('/excel', [PerpusLaporanController::class, 'exportExcel']);
    });
});

// ===== Pertemuan 15: Latihan =====
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// ===== Pertemuan 16: Latihan =====
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// ===== Pertemuan 17: Latihan =====
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});


// ===== Pertemuan 18: Latihan =====
Route::get('/kontak', function () {
    return view('kontak');
});