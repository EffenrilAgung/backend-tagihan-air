<?php

namespace App\Repositories\Interfaces;

use App\Models\Tarif;
use Illuminate\Database\Eloquent\Collection;

interface TarifRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?Tarif;
    public function create(array $data): Tarif;
    public function update(int $id, array $data): Tarif;
    public function delete(int $id): bool;
}
