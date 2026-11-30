<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Siswa</label>
        <select name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
            <option value="">-- Pilih Siswa --</option>
            @foreach ($siswas as $s)
                <option value="{{ $s->id }}" {{ old('siswa_id', $kunjungan->siswa_id ?? '') == $s->id ? 'selected' : '' }}>
                    {{ $s->nama }} ({{ $s->kelas }})
                </option>
            @endforeach
        </select>
        @error('siswa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Kunjungan</label>
        <input type="date" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
               value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan ?? date('Y-m-d')) }}">
        @error('tanggal_kunjungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Keluhan</label>
    <textarea name="keluhan" rows="3" class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $kunjungan->keluhan ?? '') }}</textarea>
    @error('keluhan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Obat yang Diberikan</label>
        <select name="obat_id" class="form-select @error('obat_id') is-invalid @enderror">
            <option value="">-- Pilih Obat --</option>
            @foreach ($obats as $o)
                <option value="{{ $o->id }}" {{ old('obat_id', $kunjungan->obat_id ?? '') == $o->id ? 'selected' : '' }}>
                    {{ $o->nama_obat }} (stok: {{ $o->jumlah_stok }} {{ $o->satuan }})
                </option>
            @endforeach
        </select>
        @error('obat_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Jumlah Obat</label>
        <input type="number" name="jumlah_obat" min="1" class="form-control @error('jumlah_obat') is-invalid @enderror"
               value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? '') }}">
        @error('jumlah_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn btn-utama">Simpan</button>
<a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Batal</a>
