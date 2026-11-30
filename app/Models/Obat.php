<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Obat extends Model
{
    protected $fillable = [
        'nama_obat', 'kategori', 'jumlah_stok', 'satuan', 'tanggal_kadaluarsa',
    ];

    protected $casts = ['tanggal_kadaluarsa' => 'date'];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }
}