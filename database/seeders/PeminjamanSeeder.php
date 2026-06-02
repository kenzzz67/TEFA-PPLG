<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        // Transaksi 1: Ahmad Fauzan pinjam Laptop Asus (Status: Masih Dipinjam)
        Peminjaman::create([
            'pengguna_id' => 1, 
            'peralatan_id' => 1,
            'tanggal_pinjam' => '2026-06-01',
            'tanggal_kembali' => '2026-06-05',
            'jumlah_pinjam' => 1,
            'status' => 'Dipinjam'
        ]);

        // Transaksi 2: Rizky Pratama pinjam Mouse Logitech (Status: Udah Dikembalikan)
        Peminjaman::create([
            'pengguna_id' => 2,
            'peralatan_id' => 2,
            'tanggal_pinjam' => '2026-05-25',
            'tanggal_kembali' => '2026-05-28',
            'jumlah_pinjam' => 2,
            'status' => 'Dikembalikan'
        ]);

        
    }
}