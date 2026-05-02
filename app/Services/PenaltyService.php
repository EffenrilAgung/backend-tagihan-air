<?php

namespace App\Services;

use App\Repositories\Interfaces\PencatatanMeterRepositoryInterface;

class PenaltyService
{
    public const DENDA_PERSEN = 0.10;

    public function __construct(
        protected PencatatanMeterRepositoryInterface $pencatatanMeterRepository
    ) {}

    /**
     * Terapkan denda untuk semua tagihan yang belum dibayar.
     * Denda 10% dari total_tagihan_dasar.
     * Tagihan jatuh tempo setiap tanggal 15.
     */
    public function applyPenalty(): int
    {
        $unpaidBills = $this->pencatatanMeterRepository->getUnpaidBills();
        $updatedCount = 0;

        foreach ($unpaidBills as $bill) {
            // Hanya terapkan jika belum pernah kena denda
            if ($bill->denda_persen == 0 || is_null($bill->denda_persen)) {
                $dendaRp = (int) round($bill->total_tagihan_dasar * self::DENDA_PERSEN);
                $totalSetelahDenda = $bill->total_tagihan_dasar + $dendaRp;

                $this->pencatatanMeterRepository->update($bill->id, [
                    'denda_persen' => self::DENDA_PERSEN,
                    'denda_rp' => $dendaRp,
                    'hasil_pembulatan' => 0,
                    'hasil_setelah_denda' => $totalSetelahDenda,
                ]);

                $updatedCount++;
            }
        }

        return $updatedCount;
    }
}
