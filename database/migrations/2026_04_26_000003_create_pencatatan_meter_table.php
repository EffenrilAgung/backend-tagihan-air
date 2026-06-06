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
        Schema::create('pencatatan_meter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
            $table->date('tanggal_pencatatan');

            // Data Meteran
            $table->integer('meter_awal');
            $table->integer('meter_akhir');
            $table->integer('pemakaian_m3');

            // Komponen Biaya (Snapshot)
            $table->integer('tarif_saat_ini');
            $table->integer('total_tagihan_dasar');

            // Penyesuaian & Denda
            $table->decimal('denda_persen', 5, 2)->nullable();
            $table->integer('denda_rp')->nullable();
            $table->integer('hasil_pembulatan')->nullable();
            $table->integer('hasil_setelah_denda')->nullable();

            // Multimedia & Status
            $table->string('foto_meteran_path')->nullable();
            $table->boolean('status_bayar')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pencatatan_meter');
    }
};
