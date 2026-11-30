@extends('layouts.app')
@section('title', 'Data Obat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="judul mb-0">Data Obat</h3>
    <a href="{{ route('obat.create') }}" class="btn btn-utama">+ Tambah Obat</a>
</div>

{{-- Pencarian & Filter --}}
<div class="card card-body shadow-sm mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" id="cari" class="form-control" placeholder="Cari nama obat / kategori...">
        </div>
        <div class="col-md-4">
            <select id="filterKategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($obats->pluck('kategori')->unique() as $kategori)
                    <option value="{{ $kategori }}">{{ $kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select id="filterStok" class="form-select">
                <option value="">Semua Stok</option>
                <option value="habis">Habis</option>
                <option value="menipis">Menipis (1-10)</option>
                <option value="aman">Aman (lebih dari 10)</option>
            </select>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>No</th><th>Nama Obat</th><th>Kategori</th><th>Stok</th>
                <th>Kadaluarsa</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($obats as $obat)
            @php
                if ($obat->jumlah_stok == 0) {
                    $status = 'habis';
                } elseif ($obat->jumlah_stok <= 10) {
                    $status = 'menipis';
                } else {
                    $status = 'aman';
                }
            @endphp
            <tr class="baris"
                data-cari="{{ strtolower($obat->nama_obat . ' ' . $obat->kategori) }}"
                data-kategori="{{ $obat->kategori }}"
                data-stok="{{ $status }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kategori }}</td>
                <td>
                    {{ $obat->jumlah_stok }} {{ $obat->satuan }}
                    @if ($status == 'habis')
                        <span class="badge bg-danger">Habis</span>
                    @elseif ($status == 'menipis')
                        <span class="badge bg-warning text-dark">Menipis</span>
                    @endif
                </td>
                <td>{{ $obat->tanggal_kadaluarsa ? date('d/m/Y', strtotime($obat->tanggal_kadaluarsa)) : '-' }}</td>
                <td>
                    <a href="{{ route('obat.edit', $obat->id) }}" class="btn btn-sm btn-ubah">Ubah</a>
                    <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus obat ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        <tr id="kosong" style="display:none">
            <td colspan="6" class="text-center text-muted py-3">Data tidak ditemukan</td>
        </tr>
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    const cari = document.getElementById('cari');
    const filterKategori = document.getElementById('filterKategori');
    const filterStok = document.getElementById('filterStok');

    function saring() {
        let ada = false;
        document.querySelectorAll('.baris').forEach(function (baris) {
            let cocok = baris.dataset.cari.includes(cari.value.toLowerCase())
                && (filterKategori.value === '' || baris.dataset.kategori === filterKategori.value)
                && (filterStok.value === '' || baris.dataset.stok === filterStok.value);

            baris.style.display = cocok ? '' : 'none';
            if (cocok) ada = true;
        });
        document.getElementById('kosong').style.display = ada ? 'none' : '';
    }

    cari.addEventListener('input', saring);
    filterKategori.addEventListener('change', saring);
    filterStok.addEventListener('change', saring);
</script>
@endpush
