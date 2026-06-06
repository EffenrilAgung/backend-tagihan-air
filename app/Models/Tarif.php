<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarif extends Model
{
    protected $table = 'tarif';

    protected $fillable = [
        'nama_kategori',
        'harga_per_m3',
    ];

    /**
     * Relasi ke pelanggan yang menggunakan tarif ini.
     */
    public function pelanggan(): HasMany
    {
        return $this->hasMany(Pelanggan::class);
    }
}
