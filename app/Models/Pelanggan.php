<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'no_hp',
        'tarif_id',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }

    /**
     * Relasi ke tarif yang digunakan pelanggan.
     */
    public function tarif(): BelongsTo
    {
        return $this->belongsTo(Tarif::class);
    }

    /**
     * Relasi ke pencatatan meter pelanggan.
     */
    public function pencatatanMeter(): HasMany
    {
        return $this->hasMany(PencatatanMeter::class);
    }
}
