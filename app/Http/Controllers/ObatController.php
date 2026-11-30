<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::latest()->paginate(10);

        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        Obat::create($this->validateData($request));

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $obat->update($this->validateData($request));

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil diubah.');
    }

    public function destroy(Obat $obat)
    {
        try {
            $obat->delete();
        } catch (QueryException $e) {
            return redirect()->route('obat.index')
                ->with('error', 'Obat tidak bisa dihapus karena sudah dipakai di data kunjungan.');
        }

        return redirect()->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_obat'          => 'required|string|max:255',
            'kategori'           => 'required|string|max:100',
            'jumlah_stok'        => 'required|integer|min:0',
            'satuan'             => 'required|string|max:30',
            'tanggal_kadaluarsa' => 'nullable|date',
        ]);
    }
}
