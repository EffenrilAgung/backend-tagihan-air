<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TagihanPdamInduk extends Model
{
    protected $table = 'tagihan_pdam_induk';

    protected $fillable = [
        'periode_bulan',
        'meter_lalu',
        'meter_kini',
        'total_pemakaian_satuan',
        'jumlah_tagihan_rp',
    ];

    /**
     * Relasi ke laporan bulanan.
     */
    public function laporanBulanan(): HasOne
    {
        return $this->hasOne(LaporanBulanan::class);
    }
}
