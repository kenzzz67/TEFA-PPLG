@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-gray-800 flex items-center gap-2">
            Daftar Data Pengguna TEFA PPLG
        </h2>
        <a href="{{ route('pengguna.create') }}" class="bg-rose-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-rose-700 shadow-sm transition duration-200">
            <i class="fa-solid fa-user-plus text-xs mr-1"></i> Tambah Siswa
        </a>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-100">
        <table class="w-full text-left border-collapse bg-white">
            <thead class="bg-gray-50 text-gray-700 text-sm uppercase font-semibold">
                <tr>
                    <th class="px-6 py-3 border-b">Nama Lengkap</th>
                    <th class="px-6 py-3 border-b">Kelas</th>
                    <th class="px-6 py-3 border-b">Jurusan</th>
                    <th class="px-6 py-3 border-b">No. HP / WA</th>
                    <th class="px-6 py-3 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-600 text-sm">
                @forelse($pengguna as $row)
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $row->nama }}</td>
                    <td class="px-6 py-4">{{ $row->kelas }}</td>
                    <td class="px-6 py-4 text-rose-700 font-semibold">{{ $row->jurusan }}</td>
                    <td class="px-6 py-4">{{ $row->no_hp }}</td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-2">
                            <a href="{{ route('pengguna.edit', $row->id) }}" class="bg-rose-50 text-rose-700 px-3 py-1.5 rounded-md hover:bg-rose-100 text-xs font-semibold transition flex items-center gap-1">
                                <i class="fa-solid fa-user-pen text-[10px]"></i> Edit
                            </a>
                            <form action="{{ route('pengguna.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data siswa ini?')">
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
                    <td colspan="5" class="px-6 py-10 text-center text-gray-400">Belum ada data siswa terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection