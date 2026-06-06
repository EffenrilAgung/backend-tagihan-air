<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_bulanan', function (Blueprint $table) {
            $table->id();
            $table->string('periode_bulan')->unique();
            $table->foreignId('tagihan_pdam_induk_id')->constrained('tagihan_pdam_induk')->onDelete('cascade');

            // Agregasi Pelanggan
            $table->integer('total_pemakaian_pelanggan_m3');
            $table->integer('total_tagihan_pelanggan_rp');

            // HASIL SELISIH (Loss/Result)
            $table->integer('selisih_pemakaian_m3');
            $table->integer('selisih_keuangan_rp');

            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_bulanan');
    }
};
