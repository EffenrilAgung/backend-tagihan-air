<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class PencatatanMeterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pelanggan_id' => $this->pelanggan_id,
            'pelanggan' => new PelangganResource($this->whenLoaded('pelanggan')),
            'tanggal_pencatatan' => $this->tanggal_pencatatan?->format('Y-m-d'),
            'meter_awal' => $this->meter_awal,
            'meter_akhir' => $this->meter_akhir,
            'pemakaian_m3' => $this->pemakaian_m3,
            'tarif_saat_ini' => $this->tarif_saat_ini,
            'total_tagihan_dasar' => $this->total_tagihan_dasar,
            'denda_persen' => $this->denda_persen,
            'hasil_pembulatan' => $this->hasil_pembulatan,
            'hasil_setelah_denda' => $this->hasil_setelah_denda,
            'foto_meteran_path' => $this->foto_meteran_path
                ? Storage::disk('public')->url($this->foto_meteran_path)
                : null,
            'status_bayar' => $this->status_bayar,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
