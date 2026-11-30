<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungans = Kunjungan::with('siswa', 'obat')->latest('tanggal_kunjungan')->get();
        $obats      = Obat::all();
        $kelasList  = Siswa::select('kelas')->distinct()->pluck('kelas');

        return view('kunjungan.index', compact('kunjungans', 'obats', 'kelasList'));
    }

    public function create()
    {
        $siswas = Siswa::all();
        $obats  = Obat::all();

        return view('kunjungan.create', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'          => 'required',
            'obat_id'           => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        // cek stok obat
        $obat = Obat::find($request->obat_id);
        if ($request->jumlah_obat > $obat->jumlah_stok) {
            return back()->withInput()->with('error', 'Stok tidak cukup! Sisa stok ' . $obat->nama_obat . ': ' . $obat->jumlah_stok);
        }

        // kurangi stok, lalu simpan kunjungan
        $obat->decrement('jumlah_stok', $request->jumlah_obat);
        Kunjungan::create($request->all());

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil ditambahkan');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswas = Siswa::all();
        $obats  = Obat::all();

        return view('kunjungan.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'siswa_id'          => 'required',
            'obat_id'           => 'required',
            'tanggal_kunjungan' => 'required|date',
            'keluhan'           => 'required',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        // stok yang tersedia (jika obatnya sama, stok lama dihitung kembali)
        $obatBaru = Obat::find($request->obat_id);
        $stokTersedia = $obatBaru->jumlah_stok;
        if ($kunjungan->obat_id == $request->obat_id) {
            $stokTersedia = $stokTersedia + $kunjungan->jumlah_obat;
        }

        if ($request->jumlah_obat > $stokTersedia) {
            return back()->withInput()->with('error', 'Stok tidak cukup! Stok tersedia: ' . $stokTersedia);
        }

        // kembalikan stok lama, lalu kurangi stok baru
        Obat::find($kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);
        Obat::find($request->obat_id)->decrement('jumlah_stok', $request->jumlah_obat);

        $kunjungan->update($request->all());

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diubah');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        // stok obat dikembalikan
        Obat::find($kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);

        $kunjungan->delete();

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus');
    }
}
