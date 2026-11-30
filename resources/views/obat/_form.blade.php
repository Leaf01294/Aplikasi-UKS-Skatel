<div class="mb-3">
    <label class="form-label">Nama Obat / Perlengkapan</label>
    <input type="text" name="nama_obat" class="form-control @error('nama_obat') is-invalid @enderror"
           value="{{ old('nama_obat', $obat->nama_obat ?? '') }}">
    @error('nama_obat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
               value="{{ old('kategori', $obat->kategori ?? '') }}" placeholder="Contoh: Obat Demam">
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Kadaluarsa</label>
        <input type="date" name="tanggal_kadaluarsa" class="form-control"
               value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jumlah Stok</label>
        <input type="number" name="jumlah_stok" class="form-control @error('jumlah_stok') is-invalid @enderror"
               value="{{ old('jumlah_stok', $obat->jumlah_stok ?? '') }}">
        @error('jumlah_stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
               value="{{ old('satuan', $obat->satuan ?? '') }}" placeholder="tablet / pcs / botol">
        @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn btn-utama">Simpan</button>
<a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
