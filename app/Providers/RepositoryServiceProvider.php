<?php

namespace App\Providers;

use App\Repositories\AuthRepository;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Repositories\Interfaces\LaporanBulananRepositoryInterface;
use App\Repositories\Interfaces\PembayaranRepositoryInterface;
use App\Repositories\Interfaces\PelangganRepositoryInterface;
use App\Repositories\Interfaces\PencatatanMeterRepositoryInterface;
use App\Repositories\Interfaces\TagihanPdamIndukRepositoryInterface;
use App\Repositories\Interfaces\TarifRepositoryInterface;
use App\Repositories\LaporanBulananRepository;
use App\Repositories\PembayaranRepository;
use App\Repositories\PelangganRepository;
use App\Repositories\PencatatanMeterRepository;
use App\Repositories\TagihanPdamIndukRepository;
use App\Repositories\TarifRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(TarifRepositoryInterface::class, TarifRepository::class);
        $this->app->bind(PelangganRepositoryInterface::class, PelangganRepository::class);
        $this->app->bind(PencatatanMeterRepositoryInterface::class, PencatatanMeterRepository::class);
        $this->app->bind(TagihanPdamIndukRepositoryInterface::class, TagihanPdamIndukRepository::class);
        $this->app->bind(LaporanBulananRepositoryInterface::class, LaporanBulananRepository::class);
        $this->app->bind(PembayaranRepositoryInterface::class, PembayaranRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
