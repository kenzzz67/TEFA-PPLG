@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
            Log Transaksi Peminjaman Alat
        </h2>
        <a href="{{ route('peminjaman.create') }}" class="bg-rose-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-rose-700 shadow-sm transition duration-200">
            <i class="fa-solid fa-plus text-xs mr-1"></i> Catat Pinjaman Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-100">
        <table class="w-full text-left border-collapse bg-white">
            <thead class="bg-gray-50 text-gray-700 text-sm uppercase font-semibold">
                <tr>
                    <th class="px-6 py-3 border-b">Nama Siswa</th>
                    <th class="px-6 py-3 border-b">Alat yang Dipinjam</th>
                    <th class="px-6 py-3 border-b text-center">Jumlah</th>
                    <th class="px-6 py-3 border-b">Tgl Pinjam</th>
                    <th class="px-6 py-3 border-b">Tgl Kembali</th>
                    <th class="px-6 py-3 border-b text-center">Status</th>
                    <th class="px-6 py-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-600 text-sm">
                @forelse($peminjaman as $row)
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $row->pengguna->nama }}</div>
                        <div class="text-xs text-gray-400">{{ $row->pengguna->kelas }}</div>
                    </td>
                    <td class="px-6 py-4 text-rose-700 font-medium">{{ $row->peralatan->nama_peralatan }}</td>
                    <td class="px-6 py-4 text-center font-bold text-gray-800">{{ $row->jumlah_pinjam }} Unit</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d M Y') }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($row->tanggal_kembali)->format('d M Y') }}</td>
                    
                    <td class="px-6 py-4 text-center">
                        @if($row->status == 'Dipinjam')
                            <span class="bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-semibold border border-amber-200 inline-flex items-center gap-1">
                                <i class="fa-solid fa-clock text-[10px]"></i> Dipinjam
                            </span>
                        @else
                            <span class="bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-semibold border border-emerald-200 inline-flex items-center gap-1">
                                <i class="fa-solid fa-circle-check text-[10px]"></i> Kembali
                            </span>
                        @endif
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-2">
                            @if($row->status == 'Dipinjam')
                                <a href="{{ route('peminjaman.edit', $row->id) }}" class="bg-rose-50 text-rose-700 px-3 py-1.5 rounded-md hover:bg-rose-100 text-xs font-semibold transition flex items-center gap-1">
                                    <i class="fa-solid fa-file-pen text-[10px]"></i> Edit
                                </a>
                                
                                <form action="{{ route('peminjaman.kembalikan', $row->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-md hover:bg-emerald-700 text-xs font-semibold transition flex items-center gap-1">
                                        <i class="fa-solid fa-arrow-rotate-left text-[10px]"></i> Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-gray-400 italic flex items-center gap-1">
                                    <i class="fa-solid fa-lock text-[10px]"></i> Aksi Terkunci
                                </span>
                            @endif

                            <form action="{{ route('peminjaman.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-zinc-100 text-zinc-500 hover:bg-zinc-200 p-1.5 rounded-md transition text-xs">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-gray-400">Belum ada data transaksi peminjaman alat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection