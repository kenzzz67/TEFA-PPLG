<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    /**
     * TAMPILKAN HALAMAN LOG TRANSAKSI
     */
    public function index()
    {
        // Mengambil data peminjaman beserta data pengguna & peralatan yang terelasi
        $peminjaman = Peminjaman::with(['pengguna', 'peralatan'])->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * TAMPILKAN FORM TAMBAH PINJAMAN
     */
    public function create()
    {
        // Mengambil semua data pengguna & peralatan untuk isi pilihan Dropdown di form
        $pengguna = Pengguna::all();
        $peralatan = Peralatan::all();
        return view('peminjaman.create', compact('pengguna', 'peralatan'));
    }

    /**
     * PROSES SIMPAN TRANSAKSI BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'pengguna_id' => 'required',
            'peralatan_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        // Simpan ke database, kolom status otomatis terisi 'Dipinjam' secara default
        Peminjaman::create($request->all());

        return redirect()->route('peminjaman.index')->with('success', 'Catatan peminjaman baru berhasil disimpan!');
    }

    /**
     * TAMPILKAN FORM EDIT TRANSAKSI
     */
    public function edit(Peminjaman $peminjaman)
    {
        // PROTEKSI LEVEL SIGMA: Jika status sudah dikembalikan, blokir akses edit via URL!
        if ($peminjaman->status == 'Dikembalikan') {
            return redirect()->route('peminjaman.index')->with('error', 'Transaksi yang sudah selesai tidak boleh diedit!');
        }

        $pengguna = Pengguna::all();
        $peralatan = Peralatan::all();
        return view('peminjaman.edit', compact('peminjaman', 'pengguna', 'peralatan'));
    }

    /**
     * PROSES UPDATE TRANSAKSI
     */
    public function update(Request $request, Peminjaman $peminjaman)
    {
        // PROTEKSI TAMBAHAN: Jaga-jaga jika ada yang nakal lewat Postman
        if ($peminjaman->status == 'Dikembalikan') {
            return redirect()->route('peminjaman.index')->with('error', 'Transaksi yang sudah selesai tidak boleh diubah!');
        }

        $request->validate([
            'pengguna_id' => 'required',
            'peralatan_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'jumlah_pinjam' => 'required|integer|min:1',
        ]);

        $peminjaman->update($request->all());

        return redirect()->route('peminjaman.index')->with('success', 'Data log transaksi berhasil diperbarui!');
    }

    /**
     * PROSES HAPUS TRANSAKSI
     */
    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'Data log transaksi berhasil dihapus!');
    }

    /**
     * ➕ FITUR BONUS SAKTI: PROSES MENGEMBALIKAN ALAT (UBAH STATUS)
     */
    public function kembalikan(Peminjaman $peminjaman)
    {
        // Ubah status dari 'Dipinjam' menjadi 'Dikembalikan'
        $peminjaman->update([
            'status' => 'Dikembalikan'
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Alat berhasil dikembalikan! Akses tombol edit otomatis dikunci.');
    }
}