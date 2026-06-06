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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pencatatan_meter_id')->constrained('pencatatan_meter')->onDelete('cascade');
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');

            // Detail Tagihan (snapshot saat bayar)
            $table->integer('jumlah_tagihan');           // total_tagihan_dasar original
            $table->decimal('denda_persen', 5, 2)->default(0);  // 0 atau 10.00
            $table->integer('denda_rp')->default(0);            // hasil perhitungan denda

            // Total yang dibayar
            $table->integer('jumlah_dibayar');           // jumlah_tagihan + denda_rp

            // Info Pembayaran
            $table->date('tanggal_bayar');
            $table->string('metode_bayar')->default('tunai');   // tunai, transfer, etc
            $table->string('catatan')->nullable();

            $table->timestamps();

            // Satu tagihan hanya bisa dibayar sekali (one-to-one)
            $table->unique('pencatatan_meter_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
