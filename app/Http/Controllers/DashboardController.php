<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Peralatan;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Menghitung total data dari masing-masing tabel
        $totalSiswa = Pengguna::count();
        $totalStokAlat = Peralatan::sum('jumlah_stok');
        
        // 2. Menghitung berdasarkan status peminjaman baru kita
        $totalDipinjam = Peminjaman::where('status', 'Dipinjam')->count();
        $totalSelesai = Peminjaman::where('status', 'Dikembalikan')->count();

        // 3. Mengambil 5 transaksi paling baru untuk dipajang di dashboard
        $transaksiTerbaru = Peminjaman::with(['pengguna', 'peralatan'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalSiswa', 
            'totalStokAlat', 
            'totalDipinjam', 
            'totalSelesai', 
            'transaksiTerbaru'
        ));
    }
}