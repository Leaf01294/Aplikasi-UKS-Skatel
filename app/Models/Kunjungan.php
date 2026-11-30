<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungan';
    protected $fillable = ['siswa_id', 'obat_id', 'tanggal_kunjungan', 'keluhan', 'jumlah_obat'];

    // 1 kunjungan milik 1 siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // 1 kunjungan memakai 1 obat
    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}
