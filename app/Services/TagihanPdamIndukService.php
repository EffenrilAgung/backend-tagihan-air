<?php

namespace App\Services;

use App\Repositories\Interfaces\TagihanPdamIndukRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagihanPdamIndukService
{
    public function __construct(
        protected TagihanPdamIndukRepositoryInterface $tagihanPdamIndukRepository
    ) {}

    public function getAll(): Collection
    {
        return $this->tagihanPdamIndukRepository->getAll();
    }

    public function findById(int $id): ?\App\Models\TagihanPdamInduk
    {
        return $this->tagihanPdamIndukRepository->findById($id);
    }

    public function create(array $data): \App\Models\TagihanPdamInduk
    {
        return $this->tagihanPdamIndukRepository->create($data);
    }

    public function update(int $id, array $data): \App\Models\TagihanPdamInduk
    {
        return $this->tagihanPdamIndukRepository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->tagihanPdamIndukRepository->delete($id);
    }
}
