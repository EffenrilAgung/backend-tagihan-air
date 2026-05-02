<?php

namespace App\Repositories;

use App\Models\TagihanPdamInduk;
use App\Repositories\Interfaces\TagihanPdamIndukRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagihanPdamIndukRepository implements TagihanPdamIndukRepositoryInterface
{
    public function getAll(): Collection
    {
        return TagihanPdamInduk::all();
    }

    public function findById(int $id): ?TagihanPdamInduk
    {
        return TagihanPdamInduk::find($id);
    }

    public function create(array $data): TagihanPdamInduk
    {
        return TagihanPdamInduk::create($data);
    }

    public function update(int $id, array $data): TagihanPdamInduk
    {
        $tagihan = TagihanPdamInduk::findOrFail($id);
        $tagihan->update($data);
        return $tagihan;
    }

    public function delete(int $id): bool
    {
        return TagihanPdamInduk::destroy($id) > 0;
    }
}
