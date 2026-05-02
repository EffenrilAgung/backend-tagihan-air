<?php

namespace App\Services;

use App\Repositories\Interfaces\PencatatanMeterRepositoryInterface;
use App\Repositories\Interfaces\PelangganRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PencatatanMeterService
{
    public function __construct(
        protected PencatatanMeterRepositoryInterface $pencatatanMeterRepository,
        protected PelangganRepositoryInterface $pelangganRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->pencatatanMeterRepository->getAll();
    }

    public function findById(int $id): ?\App\Models\PencatatanMeter
    {
        return $this->pencatatanMeterRepository->findById($id);
    }

    public function getByPelangganId(int $pelangganId): Collection
    {
        return $this->pencatatanMeterRepository->getByPelangganId($pelangganId);
    }

    public function create(array $data, ?UploadedFile $foto = null): \App\Models\PencatatanMeter
    {
        // Cari pelanggan untuk mendapatkan tarif
        $pelanggan = $this->pelangganRepository->findById($data['pelanggan_id']);
        if (! $pelanggan) {
            throw new \InvalidArgumentException('Pelanggan tidak ditemukan.');
        }

        // Hitung pemakaian
        $pemakaianM3 = $data['meter_akhir'] - $data['meter_awal'];
        $data['pemakaian_m3'] = $pemakaianM3;

        // Snapshot tarif saat ini
        $tarifSaatIni = $pelanggan->tarif->harga_per_m3;
        $data['tarif_saat_ini'] = $tarifSaatIni;
        $data['total_tagihan_dasar'] = $pemakaianM3 * $tarifSaatIni;

        // Upload foto jika ada
        if ($foto) {
            $path = $foto->store('foto-meteran', 'public');
            $data['foto_meteran_path'] = $path;
        }

        return $this->pencatatanMeterRepository->create($data);
    }

    public function update(int $id, array $data, ?UploadedFile $foto = null): \App\Models\PencatatanMeter
    {
        $pencatatan = $this->pencatatanMeterRepository->findById($id);
        if (! $pencatatan) {
            throw new \InvalidArgumentException('Pencatatan meter tidak ditemukan.');
        }

        // Jika meter_awal atau meter_akhir diubah, hitung ulang
        if (isset($data['meter_awal']) || isset($data['meter_akhir'])) {
            $meterAwal = $data['meter_awal'] ?? $pencatatan->meter_awal;
            $meterAkhir = $data['meter_akhir'] ?? $pencatatan->meter_akhir;
            $pemakaianM3 = $meterAkhir - $meterAwal;
            $data['pemakaian_m3'] = $pemakaianM3;

            $tarifSaatIni = $data['tarif_saat_ini'] ?? $pencatatan->tarif_saat_ini;
            $data['total_tagihan_dasar'] = $pemakaianM3 * $tarifSaatIni;
        }

        // Upload foto baru jika ada, hapus yang lama
        if ($foto) {
            if ($pencatatan->foto_meteran_path) {
                Storage::disk('public')->delete($pencatatan->foto_meteran_path);
            }
            $path = $foto->store('foto-meteran', 'public');
            $data['foto_meteran_path'] = $path;
        }

        return $this->pencatatanMeterRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $pencatatan = $this->pencatatanMeterRepository->findById($id);
        if ($pencatatan && $pencatatan->foto_meteran_path) {
            Storage::disk('public')->delete($pencatatan->foto_meteran_path);
        }
        return $this->pencatatanMeterRepository->delete($id);
    }

    /**
     * Mock method untuk proses OCR. Nanti bisa diintegrasikan dengan API OCR pihak ketiga.
     */
    public function processOcr(string $fotoPath): array
    {
        // TODO: Implementasikan integrasi dengan API OCR pihak ketiga
        // Saat ini mengembalikan data dummy
        return [
            'meter_awal' => 0,
            'meter_akhir' => 0,
            'confidence' => 0,
        ];
    }
}
