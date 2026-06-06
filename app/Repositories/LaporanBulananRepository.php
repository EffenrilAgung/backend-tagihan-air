<?php

namespace App\Repositories;

use App\Models\LaporanBulanan;
use App\Repositories\Interfaces\LaporanBulananRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LaporanBulananRepository implements LaporanBulananRepositoryInterface
{
    public function getAll(): Collection
    {
        return LaporanBulanan::with('tagihanPdamInduk')->get();
    }

    public function findById(int $id): ?LaporanBulanan
    {
        return LaporanBulanan::with('tagihanPdamInduk')->find($id);
    }

    public function findByPeriode(string $periodeBulan): ?LaporanBulanan
    {
        return LaporanBulanan::with('tagihanPdamInduk')
            ->where('periode_bulan', $periodeBulan)
            ->first();
    }

    public function create(array $data): LaporanBulanan
    {
        return LaporanBulanan::create($data);
    }

    public function update(int $id, array $data): LaporanBulanan
    {
        $laporan = LaporanBulanan::findOrFail($id);
        $laporan->update($data);
        return $laporan;
    }

    public function delete(int $id): bool
    {
        return LaporanBulanan::destroy($id) > 0;
    }
}
