<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';
    protected $fillable = ['nama_obat', 'kategori', 'jumlah_stok', 'satuan', 'tanggal_kadaluarsa'];

    // 1 obat bisa diberikan di banyak kunjungan
    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}
