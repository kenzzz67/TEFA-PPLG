@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 max-w-lg mx-auto">
    <div class="flex items-center gap-2 mb-6">
        <h2 class="text-lg font-bold text-gray-800">
            <i class="fa-solid fa-user-plus text-rose-600 mr-1"></i> Tambah Data Siswa
        </h2>
    </div>

    <form action="{{ route('pengguna.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
            <input type="text" name="nama" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" placeholder="Contoh: Ahmad Fauzan" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                <input type="text" name="kelas" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" placeholder="Contoh: XI PPLG 1" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                <input type="text" name="jurusan" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" placeholder="Contoh: PPLG" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-rose-500 focus:ring-rose-500 text-sm" placeholder="Contoh: 08123456789" required>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('pengguna.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
            <button type="submit" class="bg-rose-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-rose-700 shadow-sm transition">
                <i class="fa-solid fa-floppy-disk mr-1"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection