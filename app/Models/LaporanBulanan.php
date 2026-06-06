<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanBulanan extends Model
{
    protected $table = 'laporan_bulanan';

    protected $fillable = [
        'periode_bulan',
        'tagihan_pdam_induk_id',
        'total_pemakaian_pelanggan_m3',
        'total_tagihan_pelanggan_rp',
        'selisih_pemakaian_m3',
        'selisih_keuangan_rp',
        'catatan',
    ];

    /**
     * Relasi ke tagihan PDAM induk.
     */
    public function tagihanPdamInduk(): BelongsTo
    {
        return $this->belongsTo(TagihanPdamInduk::class);
    }
}
