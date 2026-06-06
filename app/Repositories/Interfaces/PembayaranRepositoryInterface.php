<?php

namespace App\Repositories\Interfaces;

use App\Models\Pembayaran;
use Illuminate\Database\Eloquent\Collection;

interface PembayaranRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Pembayaran;
    public function getByPelangganId(int $pelangganId): Collection;
    public function getByPeriode(string $startDate, string $endDate): Collection;
    public function create(array $data): Pembayaran;
    public function delete(int $id): bool;
    public function getUnpaidBillsWithPelanggan(): Collection;
}
