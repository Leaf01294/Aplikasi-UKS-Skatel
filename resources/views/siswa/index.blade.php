@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="judul mb-0">Data Siswa</h3>
    <a href="{{ route('siswa.create') }}" class="btn btn-utama">+ Tambah Siswa</a>
</div>

{{-- Pencarian & Filter --}}
<div class="card card-body shadow-sm mb-3">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" id="cari" class="form-control" placeholder="Cari nama / kelas / no. HP...">
        </div>
        <div class="col-md-4">
            <select id="filterKelas" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach ($siswas->pluck('kelas')->unique() as $kelas)
                    <option value="{{ $kelas }}">{{ $kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select id="filterJk" class="form-select">
                <option value="">Semua Jenis Kelamin</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Kelas</th><th>Jurusan</th>
                <th>Jenis Kelamin</th><th>No. HP</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($siswas as $siswa)
            <tr class="baris"
                data-cari="{{ strtolower($siswa->nama . ' ' . $siswa->kelas . ' ' . $siswa->no_hp) }}"
                data-kelas="{{ $siswa->kelas }}"
                data-jk="{{ $siswa->jenis_kelamin }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->kelas }}</td>
                <td>{{ $siswa->jurusan }}</td>
                <td>{{ $siswa->jenis_kelamin }}</td>
                <td>{{ $siswa->no_hp }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-ubah">Ubah</a>
                    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus siswa ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
        <tr id="kosong" style="display:none">
            <td colspan="7" class="text-center text-muted py-3">Data tidak ditemukan</td>
        </tr>
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
    const cari = document.getElementById('cari');
    const filterKelas = document.getElementById('filterKelas');
    const filterJk = document.getElementById('filterJk');

    function saring() {
        let ada = false;
        document.querySelectorAll('.baris').forEach(function (baris) {
            let cocok = baris.dataset.cari.includes(cari.value.toLowerCase())
                && (filterKelas.value === '' || baris.dataset.kelas === filterKelas.value)
                && (filterJk.value === '' || baris.dataset.jk === filterJk.value);

            baris.style.display = cocok ? '' : 'none';
            if (cocok) ada = true;
        });
        document.getElementById('kosong').style.display = ada ? 'none' : '';
    }

    cari.addEventListener('input', saring);
    filterKelas.addEventListener('change', saring);
    filterJk.addEventListener('change', saring);
</script>
@endpush
