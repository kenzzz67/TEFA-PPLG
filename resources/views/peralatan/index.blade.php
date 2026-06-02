@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
            Inventaris Stok Peralatan TEFA
        </h2>
        <a href="{{ route('peralatan.create') }}" class="bg-rose-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-rose-700 shadow-sm transition duration-200">
            <i class="fa-solid fa-plus text-xs mr-1"></i> Tambah Alat Baru
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-100">
        <table class="w-full text-left border-collapse bg-white">
            <thead class="bg-gray-50 text-gray-700 text-sm uppercase font-semibold">
                <tr>
                    <th class="px-6 py-3 border-b">Nama Peralatan</th>
                    <th class="px-6 py-3 border-b">Kategori</th>
                    <th class="px-6 py-3 border-b text-center">Stok</th>
                    <th class="px-6 py-3 border-b text-center">Kondisi</th>
                    <th class="px-6 py-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-600 text-sm">
                @forelse($peralatan as $row)
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $row->nama_peralatan }}</td>
                    <td class="px-6 py-4 text-zinc-500">{{ $row->kategori }}</td>
                    <td class="px-6 py-4 text-center font-bold text-gray-800">{{ $row->jumlah_stok }} Unit</td>
                    <td class="px-6 py-4 text-center">
                        @if($row->kondisi == 'Baik')
                            <span class="bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full text-xs font-semibold border border-emerald-200">Baik</span>
                        @elseif($row->kondisi == 'Rusak Ringan')
                            <span class="bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full text-xs font-semibold border border-amber-200">Rusak Ringan</span>
                        @else
                            <span class="bg-rose-50 text-rose-700 px-2.5 py-1 rounded-full text-xs font-semibold border border-rose-200">Rusak Parah</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-2">
                            <a href="{{ route('peralatan.edit', $row->id) }}" class="bg-rose-50 text-rose-700 px-3 py-1.5 rounded-md hover:bg-rose-100 text-xs font-semibold transition flex items-center gap-1">
                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Edit
                            </a>
                            <form action="{{ route('peralatan.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus alat ini?')">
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
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400">Belum ada data alat di inventaris.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection