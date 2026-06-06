<?php

namespace App\Repositories\Interfaces;

use App\Models\TagihanPdamInduk;
use Illuminate\Database\Eloquent\Collection;

interface TagihanPdamIndukRepositoryInterface
{
    public function getAll(): Collection;
    public function findById(int $id): ?TagihanPdamInduk;
    public function create(array $data): TagihanPdamInduk;
    public function update(int $id, array $data): TagihanPdamInduk;
    public function delete(int $id): bool;
}
