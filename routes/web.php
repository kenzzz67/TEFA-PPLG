<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController; // ➕ Import controller baru

// 🔄 UBAH HALAMAN UTAMA: Sekarang langsung memanggil Dashboard Statistik
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Jalur Khusus Tombol Kembalikan
Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');

// Route Resource CRUD
Route::resource('pengguna', PenggunaController::class);
Route::resource('peralatan', PeralatanController::class);
Route::resource('peminjaman', PeminjamanController::class);