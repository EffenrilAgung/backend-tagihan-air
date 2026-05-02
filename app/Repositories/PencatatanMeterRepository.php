<?php

namespace App\Repositories;

use App\Models\PencatatanMeter;
use App\Repositories\Interfaces\PencatatanMeterRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PencatatanMeterRepository implements PencatatanMeterRepositoryInterface
{
    public function getAll(): Collection
    {
        return PencatatanMeter::with('pelanggan')->get();
    }

    public function findById(int $id): ?PencatatanMeter
    {
        return PencatatanMeter::with('pelanggan')->find($id);
    }

    public function getByPelangganId(int $pelangganId): Collection
    {
        return PencatatanMeter::with('pelanggan')
            ->where('pelanggan_id', $pelangganId)
            ->orderBy('tanggal_pencatatan', 'desc')
            ->get();
    }

    public function create(array $data): PencatatanMeter
    {
        return PencatatanMeter::create($data);
    }

    public function update(int $id, array $data): PencatatanMeter
    {
        $pencatatan = PencatatanMeter::findOrFail($id);
        $pencatatan->update($data);
        return $pencatatan;
    }

    public function delete(int $id): bool
    {
        return PencatatanMeter::destroy($id) > 0;
    }

    public function getUnpaidBills(): Collection
    {
        return PencatatanMeter::with('pelanggan')
            ->where('status_bayar', false)
            ->get();
    }

    public function getByPeriode(string $startDate, string $endDate): Collection
    {
        return PencatatanMeter::with('pelanggan')
            ->whereBetween('tanggal_pencatatan', [$startDate, $endDate])
            ->get();
    }
}
