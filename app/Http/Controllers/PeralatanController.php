<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::latest()->get();
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peralatan' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer',
            'kondisi' => 'required',
        ]);

        Peralatan::create($request->all());
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $peralatan = Peralatan::findOrFail($id);
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_peralatan' => 'required',
            'kategori' => 'required',
            'jumlah_stok' => 'required|integer',
            'kondisi' => 'required',
        ]);

        $peralatan = Peralatan::findOrFail($id);
        $peralatan->update($request->all());
        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil diubah!');
    }

    public function destroy($id)
    {
        $peralatan = Peralatan::findOrFail($id);
        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus!');
    }
}