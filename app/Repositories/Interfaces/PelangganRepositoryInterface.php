<?php

namespace App\Repositories\Interfaces;

use App\Models\Pelanggan;
use Illuminate\Database\Eloquent\Collection;

interface PelangganRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Pelanggan;
    public function findByIdPelanggan(string $idPelanggan): ?Pelanggan;
    public function create(array $data): Pelanggan;
    public function update(int $id, array $data): Pelanggan;
    public function delete(int $id): bool;
    public function getActiveCustomers(): Collection;
}
