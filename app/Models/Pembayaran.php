<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pencatatan_meter_id',
        'pelanggan_id',
        'jumlah_tagihan',
        'denda_persen',
        'denda_rp',
        'jumlah_dibayar',
        'tanggal_bayar',
        'metode_bayar',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'denda_persen' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke pencatatan meter yang dibayar.
     */
    public function pencatatanMeter(): BelongsTo
    {
        return $this->belongsTo(PencatatanMeter::class);
    }

    /**
     * Relasi ke pelanggan.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }
}
