<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PembayaranResource extends JsonResource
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
            'pencatatan_meter_id' => $this->pencatatan_meter_id,
            'pelanggan_id' => $this->pelanggan_id,
            'pelanggan' => $this->whenLoaded('pelanggan', fn() => [
                'id' => $this->pelanggan->id,
                'id_pelanggan' => $this->pelanggan->id_pelanggan,
                'nama' => $this->pelanggan->nama,
                'no_hp' => $this->pelanggan->no_hp,
            ]),
            'pencatatan_meter' => $this->whenLoaded('pencatatanMeter', fn() => [
                'id' => $this->pencatatanMeter->id,
                'tanggal_pencatatan' => $this->pencatatanMeter->tanggal_pencatatan,
                'meter_awal' => $this->pencatatanMeter->meter_awal,
                'meter_akhir' => $this->pencatatanMeter->meter_akhir,
                'pemakaian_m3' => $this->pencatatanMeter->pemakaian_m3,
                'total_tagihan_dasar' => $this->pencatatanMeter->total_tagihan_dasar,
            ]),
            'jumlah_tagihan' => $this->jumlah_tagihan,
            'denda_persen' => $this->denda_persen,
            'denda_rp' => $this->denda_rp,
            'jumlah_dibayar' => $this->jumlah_dibayar,
            'tanggal_bayar' => $this->tanggal_bayar->format('Y-m-d'),
            'metode_bayar' => $this->metode_bayar,
            'catatan' => $this->catatan,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
