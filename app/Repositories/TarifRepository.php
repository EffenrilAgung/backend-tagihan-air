<?php

namespace App\Repositories;

use App\Models\Tarif;
use App\Repositories\Interfaces\TarifRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TarifRepository implements TarifRepositoryInterface
{
    public function getAll(): Collection
    {
        return Tarif::all();
    }

    public function findById(int $id): ?Tarif
    {
        return Tarif::find($id);
    }

    public function create(array $data): Tarif
    {
        return Tarif::create($data);
    }

    public function update(int $id, array $data): Tarif
    {
        $tarif = Tarif::findOrFail($id);
        $tarif->update($data);
        return $tarif;
    }

    public function delete(int $id): bool
    {
        return Tarif::destroy($id) > 0;
    }
}
