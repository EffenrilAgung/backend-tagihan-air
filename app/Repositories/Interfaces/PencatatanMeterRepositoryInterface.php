<?php

namespace App\Repositories\Interfaces;

use App\Models\PencatatanMeter;
use Illuminate\Database\Eloquent\Collection;

interface PencatatanMeterRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?PencatatanMeter;
    public function getByPelangganId(int $pelangganId): Collection;
    public function create(array $data): PencatatanMeter;
    public function update(int $id, array $data): PencatatanMeter;
    public function delete(int $id): bool;
    public function getUnpaidBills(): Collection;
    public function getByPeriode(string $startDate, string $endDate): Collection;
}
