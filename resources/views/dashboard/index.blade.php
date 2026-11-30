@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h3 class="judul mb-3">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Total Siswa</div>
            <div class="kartu-angka" style="color:#972828">{{ $totalSiswa }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Total Obat</div>
            <div class="kartu-angka" style="color:#E45742">{{ $totalObat }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm"><div class="card-body">
            <div class="text-muted">Total Kunjungan</div>
            <div class="kartu-angka" style="color:#EB7F31">{{ $totalKunjungan }}</div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-body">
            <h6 class="judul">Stok Obat Menipis (10 atau kurang)</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Obat</th><th>Stok</th></tr></thead>
                <tbody>
                @forelse ($stokMenipis as $obat)
                    <tr><td>{{ $obat->nama_obat }}</td><td>{{ $obat->jumlah_stok }} {{ $obat->satuan }}</td></tr>
                @empty
                    <tr><td colspan="2" class="text-muted">Semua stok aman</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm"><div class="card-body">
            <h6 class="judul">Obat Hampir / Sudah Kadaluarsa (30 hari)</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Obat</th><th>Kadaluarsa</th></tr></thead>
                <tbody>
                @forelse ($hampirKadaluarsa as $obat)
                    <tr>
                        <td>{{ $obat->nama_obat }}</td>
                        <td>{{ date('d/m/Y', strtotime($obat->tanggal_kadaluarsa)) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-muted">Tidak ada</td></tr>
                @endforelse
                </tbody>
            </table>
        </div></div>
    </div>
</div>

<div class="card shadow-sm"><div class="card-body">
    <h6 class="judul">5 Kunjungan Terbaru</h6>
    <table class="table table-sm mb-0">
        <thead><tr><th>Tanggal</th><th>Siswa</th><th>Keluhan</th><th>Obat</th></tr></thead>
        <tbody>
        @forelse ($kunjunganTerbaru as $k)
            <tr>
                <td>{{ date('d/m/Y', strtotime($k->tanggal_kunjungan)) }}</td>
                <td>{{ $k->siswa->nama }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->obat->nama_obat }} ({{ $k->jumlah_obat }})</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Belum ada kunjungan</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
