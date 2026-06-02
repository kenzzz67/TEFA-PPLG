@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Siswa TEFA</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalSiswa }} Orang</h3>
            </div>
            <div class="bg-rose-50 text-rose-600 p-3 rounded-lg text-xl w-12 h-12 flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Stok Alat</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalStokAlat }} Pcs</h3>
            </div>
            <div class="bg-rose-50 text-rose-600 p-3 rounded-lg text-xl w-12 h-12 flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Sedang Dipinjam</p>
                <h3 class="text-2xl font-bold text-amber-600 mt-1">{{ $totalDipinjam }} Transaksi</h3>
            </div>
            <div class="bg-amber-50 text-amber-600 p-3 rounded-lg text-xl w-12 h-12 flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Sudah Kembali</p>
                <h3 class="text-2xl font-bold text-emerald-600 mt-1">{{ $totalSelesai }} Transaksi</h3>
            </div>
            <div class="bg-emerald-50 text-emerald-600 p-3 rounded-lg text-xl w-12 h-12 flex items-center justify-center shadow-sm">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

    </div>

    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
        <h2 class="text-base font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-clock text-rose-600"></i> Aktivitas Peminjaman Terbaru
        </h2>
        
        <div class="overflow-x-auto rounded-lg border border-gray-100">
            <table class="w-full text-left border-collapse bg-white">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-3 border-b">Nama Siswa</th>
                        <th class="px-6 py-3 border-b">Alat</th>
                        <th class="px-6 py-3 border-b text-center">Jumlah</th>
                        <th class="px-6 py-3 border-b text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-600 text-sm">
                    @forelse($transaksiTerbaru as $row)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="px-6 py-3 font-medium text-gray-900">{{ $row->pengguna->nama }}</td>
                        <td class="px-6 py-3 text-rose-700 font-medium">{{ $row->peralatan->nama_peralatan }}</td>
                        <td class="px-6 py-3 text-center font-semibold text-gray-700">{{ $row->jumlah_pinjam }} Unit</td>
                        <td class="px-6 py-3 text-center">
                            @if($row->status == 'Dipinjam')
                                <span class="bg-amber-50 text-amber-700 px-2.5 py-0.5 rounded-full text-xs font-semibold border border-amber-200 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-clock text-[10px]"></i> Dipinjam
                                </span>
                            @else
                                <span class="bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full text-xs font-semibold border border-emerald-200 inline-flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check text-[10px]"></i> Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada aktivitas transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection