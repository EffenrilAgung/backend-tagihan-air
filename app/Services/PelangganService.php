<?php

namespace App\Services;

use App\Repositories\Interfaces\PelangganRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PelangganService
{
    public function __construct(
        protected PelangganRepositoryInterface $pelangganRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->pelangganRepository->getAll();
    }

    public function findById(int $id): ?\App\Models\Pelanggan
    {
        return $this->pelangganRepository->findById($id);
    }

    public function create(array $data): \App\Models\Pelanggan
    {
        return $this->pelangganRepository->create($data);
    }

    public function update(int $id, array $data): \App\Models\Pelanggan
    {
        return $this->pelangganRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->pelangganRepository->delete($id);
    }

    public function getActiveCustomers(): Collection
    {
        return $this->pelangganRepository->getActiveCustomers();
    }
}
