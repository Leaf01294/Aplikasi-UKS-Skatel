<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = ['nama', 'kelas', 'jurusan', 'jenis_kelamin', 'no_hp'];

    // 1 siswa punya banyak kunjungan
    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
