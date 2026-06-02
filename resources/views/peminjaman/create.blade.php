@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 max-w-lg mx-auto">
    <div class="flex items-center gap-2 mb-6">
        <h2 class="text-lg font-bold text-gray-800">
            <i class="fa-solid fa-file-invoice text-rose-600 mr-1"></i> Catat Transaksi Peminjaman
        </h2>
    </div>

    <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa / Peminjam</label>
            <select name="pengguna_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($pengguna as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->kelas }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Alat Inventaris</label>
            <select name="peralatan_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" required>
                <option value="">-- Pilih Alat --</option>
                @foreach($peralatan as $a)
                    <option value="{{ $a->id }}">{{ $a->nama_peralatan }} - Sisa Stok: {{ $a->jumlah_stok }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Yang Dipinjam</label>
            <input type="number" name="jumlah_pinjam" min="1" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" placeholder="1" required>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('peminjaman.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
            <button type="submit" class="bg-rose-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-rose-700 shadow-sm transition">
                <i class="fa-solid fa-circle-check mr-1"></i> Konfirmasi Pinjaman
            </button>
        </div>
    </form>
</div>
@endsection