<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungan = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10);

        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create()
    {
        return view('kunjungan.create', [
            'siswa' => Siswa::orderBy('nama')->get(),
            'obat'  => Obat::orderBy('nama_obat')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data) {
            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            $this->pastikanStokCukup($obat, $data['jumlah_obat']);

            $obat->decrement('jumlah_stok', $data['jumlah_obat']);
            Kunjungan::create($data);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        return view('kunjungan.edit', [
            'kunjungan' => $kunjungan,
            'siswa'    => Siswa::orderBy('nama')->get(),
            'obat'     => Obat::orderBy('nama_obat')->get(),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $this->validateData($request);

        DB::transaction(function () use ($data, $kunjungan) {
            // 1. Kembalikan stok dari data lama
            Obat::lockForUpdate()->findOrFail($kunjungan->obat_id)
                ->increment('jumlah_stok', $kunjungan->jumlah_obat);

            // 2. Cek & kurangi stok sesuai data baru
            $obatBaru = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            $this->pastikanStokCukup($obatBaru, $data['jumlah_obat']);
            $obatBaru->decrement('jumlah_stok', $data['jumlah_obat']);

            $kunjungan->update($data);
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diubah.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            // Stok dikembalikan saat kunjungan dihapus
            Obat::findOrFail($kunjungan->obat_id)
                ->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'siswa_id'          => 'required|exists:siswa,id',
            'obat_id'           => 'required|exists:obat,id',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required|string|max:500',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);
    }

    private function pastikanStokCukup(Obat $obat, int $jumlah): void
    {
        if ($obat->jumlah_stok < $jumlah) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok {$obat->nama_obat} tidak cukup (tersisa {$obat->jumlah_stok} {$obat->satuan}).",
            ]);
        }
    }
}
