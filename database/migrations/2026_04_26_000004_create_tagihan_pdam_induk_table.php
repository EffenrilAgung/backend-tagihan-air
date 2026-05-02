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
        Schema::create('tagihan_pdam_induk', function (Blueprint $table) {
            $table->id();
            $table->string('periode_bulan');
            $table->integer('meter_lalu');
            $table->integer('meter_kini');
            $table->integer('total_pemakaian_satuan');
            $table->integer('jumlah_tagihan_rp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan_pdam_induk');
    }
};
