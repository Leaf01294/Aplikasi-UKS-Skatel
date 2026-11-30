<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $siswa->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kelas</label>
        <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror"
               value="{{ old('kelas', $siswa->kelas ?? '') }}" placeholder="Contoh: XI PPLG 1">
        @error('kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Jurusan</label>
        <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
               value="{{ old('jurusan', $siswa->jurusan ?? 'PPLG') }}">
        @error('jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">No. HP (Siswa / Orang Tua)</label>
        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
               value="{{ old('no_hp', $siswa->no_hp ?? '') }}">
        @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn btn-utama">Simpan</button>
<a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
