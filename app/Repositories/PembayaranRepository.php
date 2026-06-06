<?php

namespace App\Repositories;

use App\Models\Pembayaran;
use App\Models\PencatatanMeter;
use App\Repositories\Interfaces\PembayaranRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PembayaranRepository implements PembayaranRepositoryInterface
{
    public function getAll(): Collection
    {
        return Pembayaran::with(['pelanggan', 'pencatatanMeter'])->latest()->get();
    }

    public function findById(int $id): ?Pembayaran
    {
        return Pembayaran::with(['pelanggan', 'pencatatanMeter'])->find($id);
    }

    public function getByPelangganId(int $pelangganId): Collection
    {
        return Pembayaran::with('pencatatanMeter')
            ->where('pelanggan_id', $pelangganId)
            ->latest()
            ->get();
    }

    public function getByPeriode(string $startDate, string $endDate): Collection
    {
        return Pembayaran::with('pelanggan')
            ->whereBetween('tanggal_bayar', [$startDate, $endDate])
            ->latest()
            ->get();
    }

    public function create(array $data): Pembayaran
    {
        return Pembayaran::create($data);
    }

    public function delete(int $id): bool
    {
        return Pembayaran::destroy($id) > 0;
    }

    /**
     * Get all pencatatan_meter records that are NOT yet paid,
     * with pelanggan relation, grouped per customer.
     */
    public function getUnpaidBillsWithPelanggan(): Collection
    {
        return PencatatanMeter::with('pelanggan')
            ->where('status_bayar', false)
            ->latest('tanggal_pencatatan')
            ->get();
    }
}
