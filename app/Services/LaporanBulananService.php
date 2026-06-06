<?php

namespace App\Services;

use App\Repositories\Interfaces\LaporanBulananRepositoryInterface;
use App\Repositories\Interfaces\PencatatanMeterRepositoryInterface;
use App\Repositories\Interfaces\TagihanPdamIndukRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LaporanBulananService
{
    public function __construct(
        protected LaporanBulananRepositoryInterface $laporanBulananRepository,
        protected PencatatanMeterRepositoryInterface $pencatatanMeterRepository,
        protected TagihanPdamIndukRepositoryInterface $tagihanPdamIndukRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->laporanBulananRepository->getAll();
    }

    public function findById(int $id): ?\App\Models\LaporanBulanan
    {
        return $this->laporanBulananRepository->findById($id);
    }

    public function generateLaporan(string $periodeBulan, int $tagihanPdamIndukId): \App\Models\LaporanBulanan
    {
        // Tentukan range tanggal dari periode bulan
        $startDate = $periodeBulan . '-01';
        $endDate = date('Y-m-t', strtotime($startDate));

        // Ambil data pencatatan meter dalam periode
        $pencatatanList = $this->pencatatanMeterRepository->getByPeriode($startDate, $endDate);

        // Agregasi
        $totalPemakaian = $pencatatanList->sum('pemakaian_m3');
        $totalTagihan = $pencatatanList->sum('total_tagihan_dasar');

        // Ambil tagihan PDAM induk
        $tagihanInduk = $this->tagihanPdamIndukRepository->findById($tagihanPdamIndukId);
        if (! $tagihanInduk) {
            throw new \InvalidArgumentException('Tagihan PDAM Induk tidak ditemukan.');
        }

        // Hitung selisih
        $selisihPemakaian = $tagihanInduk->total_pemakaian_satuan - $totalPemakaian;
        $selisihKeuangan = $tagihanInduk->jumlah_tagihan_rp - $totalTagihan;

        $data = [
            'periode_bulan' => $periodeBulan,
            'tagihan_pdam_induk_id' => $tagihanPdamIndukId,
            'total_pemakaian_pelanggan_m3' => $totalPemakaian,
            'total_tagihan_pelanggan_rp' => $totalTagihan,
            'selisih_pemakaian_m3' => $selisihPemakaian,
            'selisih_keuangan_rp' => $selisihKeuangan,
        ];

        // Cek apakah sudah ada laporan untuk periode ini
        $existing = $this->laporanBulananRepository->findByPeriode($periodeBulan);
        if ($existing) {
            return $this->laporanBulananRepository->update($existing->id, $data);
        }

        return $this->laporanBulananRepository->create($data);
    }

    public function delete(int $id): bool
    {
        return $this->laporanBulananRepository->delete($id);
    }
}
