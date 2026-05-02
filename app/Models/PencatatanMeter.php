<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PencatatanMeter extends Model
{
    protected $table = 'pencatatan_meter';

    protected $fillable = [
        'pelanggan_id',
        'tanggal_pencatatan',
        'meter_awal',
        'meter_akhir',
        'pemakaian_m3',
        'tarif_saat_ini',
        'total_tagihan_dasar',
        'denda_persen',
        'denda_rp',
        'hasil_pembulatan',
        'hasil_setelah_denda',
        'foto_meteran_path',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pencatatan' => 'date',
            'status_bayar' => 'boolean',
            'denda_persen' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke pelanggan.
     */
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class);
    }

    /**
     * Relasi ke pembayaran (one-to-one).
     */
    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class);
    }
}
