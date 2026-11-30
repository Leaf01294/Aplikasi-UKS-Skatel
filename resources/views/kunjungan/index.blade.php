@extends('layouts.app')
@section('title', 'Data Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="judul mb-0">Data Kunjungan UKS</h3>
    <a href="{{ route('kunjungan.create') }}" class="btn btn-utama">+ Tambah Kunjungan</a>
</div>

{{-- Pencarian & Filter --}}
<div class="card card-body shadow-sm mb-3">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" id="cari" class="form-control" placeholder="Cari siswa / keluhan / obat...">
        </div>
        <div class="col-md-2">
            <select id="filterKelas" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select id="filterObat" class="form-select">
                <option value="">Semua Obat</option>
                @foreach ($obats as $obat)
                    <option value="{{ $obat->nama_obat }}">{{ $obat->nama_obat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" id="dari" class="form-control" title="Dari tanggal">
        </div>
        <div class="col-md-2">
            <input type="date" id="sampai" class="form-control" title="Sampai tanggal">
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>No</th><th>Tanggal</th><th>Siswa</th><th>Kelas</th>
                <th>Keluhan</th><th>Obat</th><th>Jumlah</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($kunjungans as $k)
            <tr class="baris"
                data-cari="{{ strtolower($k->siswa->nama . ' ' . $k->keluhan . ' ' . $k->obat->nama_obat) }}"
                data-kelas="{{ $k->siswa->kelas }}"
                data-obat="{{ $k->obat->nama_obat }}"
                data-tanggal="{{ $k->tanggal_kunjungan }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ date('d/m/Y', strtotime($k->tanggal_kunjungan)) }}</td>
                <td>{{ $k->siswa->nama }}</td>
                <td>{{ $k->siswa->kelas }}</td>
                <td>{{ $k->keluhan }}</td>
                <td>{{ $k->obat->nama_obat }}</td>
                <td>{{ $k->jumlah_obat }} {{ $k->obat->satuan }}</td>
                <td>
                    <a href="{{ route('kunjungan.edit', $k->id) }}" class="btn btn-sm btn-ubah">Ubah</a>
                    <form action="{{ route('kunjungan.destroy', $k->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus kunjungan ini? Stok obat akan dikembalikan.')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        <tr id="kosong" style="display:none">
            <td colspan="8" class="text-center text-muted py-3">Data tidak ditemukan</td>
        </tr>
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    const cari = document.getElementById('cari');
    const filterKelas = document.getElementById('filterKelas');
    const filterObat = document.getElementById('filterObat');
    const dari = document.getElementById('dari');
    const sampai = document.getElementById('sampai');

    function saring() {
        let ada = false;
        document.querySelectorAll('.baris').forEach(function (baris) {
            let cocok = baris.dataset.cari.includes(cari.value.toLowerCase())
                && (filterKelas.value === '' || baris.dataset.kelas === filterKelas.value)
                && (filterObat.value === '' || baris.dataset.obat === filterObat.value)
                && (dari.value === '' || baris.dataset.tanggal >= dari.value)
                && (sampai.value === '' || baris.dataset.tanggal <= sampai.value);

            baris.style.display = cocok ? '' : 'none';
            if (cocok) ada = true;
        });
        document.getElementById('kosong').style.display = ada ? 'none' : '';
    }

    cari.addEventListener('input', saring);
    filterKelas.addEventListener('change', saring);
    filterObat.addEventListener('change', saring);
    dari.addEventListener('change', saring);
    sampai.addEventListener('change', saring);
</script>
@endpush
