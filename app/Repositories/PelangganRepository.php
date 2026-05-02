<?php

namespace App\Repositories;

use App\Models\Pelanggan;
use App\Repositories\Interfaces\PelangganRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class PelangganRepository implements PelangganRepositoryInterface
{
    public function getAll(): Collection
    {
        return Pelanggan::with('tarif')->get();
    }

    public function findById(int $id): ?Pelanggan
    {
        return Pelanggan::with('tarif')->find($id);
    }

    public function findByIdPelanggan(string $idPelanggan): ?Pelanggan
    {
        return Pelanggan::with('tarif')->where('id_pelanggan', $idPelanggan)->first();
    }

    public function create(array $data): Pelanggan
    {
        return Pelanggan::create($data);
    }

    public function update(int $id, array $data): Pelanggan
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($data);
        return $pelanggan;
    }

    public function delete(int $id): bool
    {
        return Pelanggan::destroy($id) > 0;
    }

    public function getActiveCustomers(): Collection
    {
        return Pelanggan::with('tarif')->where('status_aktif', true)->get();
    }
}
