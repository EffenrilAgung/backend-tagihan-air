<?php

namespace App\Services;

use App\Repositories\Interfaces\PembayaranRepositoryInterface;
use App\Repositories\Interfaces\PencatatanMeterRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PembayaranService
{
    public const DENDA_PERSEN = 0.10; // 10%

    public function __construct(
        protected PembayaranRepositoryInterface $pembayaranRepository,
        protected PencatatanMeterRepositoryInterface $pencatatanMeterRepository,
    ) {}

    /**
     * Get all payments.
     */
    public function getAll(): Collection
    {
        return $this->pembayaranRepository->getAll();
    }

    /**
     * Find payment by ID.
     */
    public function findById(int $id)
    {
        return $this->pembayaranRepository->findById($id);
    }

    /**
     * Get payments by customer ID.
     */
    public function getByPelangganId(int $pelangganId): Collection
    {
        return $this->pembayaranRepository->getByPelangganId($pelangganId);
    }

    /**
     * Get payments by date range.
     */
    public function getByPeriode(string $startDate, string $endDate): Collection
    {
        return $this->pembayaranRepository->getByPeriode($startDate, $endDate);
    }

    /**
     * Get all unpaid bills (pencatatan_meter with status_bayar = false).
     */
    public function getUnpaidBills(): Collection
    {
        return $this->pembayaranRepository->getUnpaidBillsWithPelanggan();
    }

    /**
     * Process a payment for a meter reading bill.
     * Auto-calculates denda 10% if applicable.
     */
    public function processPayment(array $data): \App\Models\Pembayaran
    {
        $pencatatan = $this->pencatatanMeterRepository->findById($data['pencatatan_meter_id']);
        if (! $pencatatan) {
            throw new \InvalidArgumentException('Tagihan tidak ditemukan.');
        }

        if ($pencatatan->status_bayar) {
            throw new \InvalidArgumentException('Tagihan ini sudah dibayar sebelumnya.');
        }

        $dendaPersen = (float) ($pencatatan->denda_persen ?? 0);
        $dendaRp = $pencatatan->denda_rp !== null
            ? (int) $pencatatan->denda_rp
            : (int) round($pencatatan->total_tagihan_dasar * $dendaPersen);
        $jumlahDibayar = $pencatatan->hasil_setelah_denda !== null
            ? (int) $pencatatan->hasil_setelah_denda
            : $pencatatan->total_tagihan_dasar + $dendaRp;

        $paymentData = [
            'pencatatan_meter_id' => $pencatatan->id,
            'pelanggan_id' => $pencatatan->pelanggan_id,
            'jumlah_tagihan' => $pencatatan->total_tagihan_dasar,
            'denda_persen' => $dendaPersen,
            'denda_rp' => $dendaRp,
            'jumlah_dibayar' => $jumlahDibayar,
            'tanggal_bayar' => $data['tanggal_bayar'],
            'metode_bayar' => $data['metode_bayar'] ?? 'tunai',
            'catatan' => $data['catatan'] ?? null,
        ];

        return DB::transaction(function () use ($paymentData, $pencatatan) {
            $pembayaran = $this->pembayaranRepository->create($paymentData);
            $this->pencatatanMeterRepository->update($pencatatan->id, [
                'status_bayar' => true,
            ]);

            return $pembayaran->load(['pelanggan', 'pencatatanMeter']);
        });
    }

    /**
     * Apply denda 10% to all unpaid bills.
     * Only applies if denda_persen is still 0/null.
     */
    public function applyPenalty(): int
    {
        $unpaidBills = $this->pencatatanMeterRepository->getUnpaidBills();
        $updatedCount = 0;

        foreach ($unpaidBills as $bill) {
            if ($bill->denda_persen == 0 || is_null($bill->denda_persen)) {
                $dendaRp = (int) round($bill->total_tagihan_dasar * self::DENDA_PERSEN);

                $this->pencatatanMeterRepository->update($bill->id, [
                    'denda_persen' => self::DENDA_PERSEN,
                    'denda_rp' => $dendaRp,
                    'hasil_setelah_denda' => $bill->total_tagihan_dasar + $dendaRp,
                ]);

                $updatedCount++;
            }
        }

        return $updatedCount;
    }

    /**
     * Delete payment and revert status_bayar on pencatatan_meter.
     */
    public function delete(int $id): bool
    {
        $pembayaran = $this->pembayaranRepository->findById($id);
        if (! $pembayaran) {
            throw new \InvalidArgumentException('Pembayaran tidak ditemukan.');
        }

        return DB::transaction(function () use ($pembayaran, $id) {
            $this->pencatatanMeterRepository->update($pembayaran->pencatatan_meter_id, [
                'status_bayar' => false,
            ]);

            return $this->pembayaranRepository->delete($id);
        });
    }
}
