<?php

namespace App\Services;

use App\Repositories\Interfaces\TarifRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TarifService
{
    public function __construct(
        protected TarifRepositoryInterface $tarifRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->tarifRepository->getAll();
    }

    public function findById(int $id): ?\App\Models\Tarif
    {
        return $this->tarifRepository->findById($id);
    }

    public function create(array $data): \App\Models\Tarif
    {
        return $this->tarifRepository->create($data);
    }

    public function update(int $id, array $data): \App\Models\Tarif
    {
        return $this->tarifRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->tarifRepository->delete($id);
    }
}
