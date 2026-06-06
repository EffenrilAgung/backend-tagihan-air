<?php

namespace App\Repositories\Interfaces;

use App\Models\LaporanBulanan;
use Illuminate\Database\Eloquent\Collection;

interface LaporanBulananRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?LaporanBulanan;
    public function findByPeriode(string $periodeBulan): ?LaporanBulanan;
    public function create(array $data): LaporanBulanan;
    public function update(int $id, array $data): LaporanBulanan;
    public function delete(int $id): bool;
}
