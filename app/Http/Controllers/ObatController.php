<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat'   => 'required',
            'kategori'    => 'required',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan'      => 'required',
        ]);

        Obat::create($request->all());

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat'   => 'required',
            'kategori'    => 'required',
            'jumlah_stok' => 'required|integer|min:0',
            'satuan'      => 'required',
        ]);

        $obat->update($request->all());

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah');
    }

    public function destroy(Obat $obat)
    {
        // obat yang sudah pernah dipakai tidak boleh dihapus
        if ($obat->kunjungans()->count() > 0) {
            return back()->with('error', 'Obat tidak bisa dihapus karena sudah dipakai di data kunjungan');
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus');
    }
}
