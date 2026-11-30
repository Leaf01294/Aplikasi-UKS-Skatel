<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa     = Siswa::count();
        $totalObat      = Obat::count();
        $totalKunjungan = Kunjungan::count();

        // obat dengan stok 10 atau kurang
        $stokMenipis = Obat::where('jumlah_stok', '<=', 10)->get();

        // obat yang sudah / akan kadaluarsa dalam 30 hari
        $hampirKadaluarsa = Obat::whereDate('tanggal_kadaluarsa', '<=', now()->addDays(30))->get();

        $kunjunganTerbaru = Kunjungan::with('siswa', 'obat')->latest('tanggal_kunjungan')->take(5)->get();

        return view('dashboard.index', compact(
            'totalSiswa', 'totalObat', 'totalKunjungan',
            'stokMenipis', 'hampirKadaluarsa', 'kunjunganTerbaru'
        ));
    }
}
