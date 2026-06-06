<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Index untuk query tagihan belum dibayar dan laporan pembayaran per tanggal.
     */
    public function up(): void
    {
        Schema::table('pencatatan_meter', function (Blueprint $table) {
            $table->index(['status_bayar', 'tanggal_pencatatan'], 'pencatatan_meter_status_tanggal_idx');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->index('tanggal_bayar', 'pembayaran_tanggal_bayar_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pencatatan_meter', function (Blueprint $table) {
            $table->dropIndex('pencatatan_meter_status_tanggal_idx');
        });

        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropIndex('pembayaran_tanggal_bayar_idx');
        });
    }
};
