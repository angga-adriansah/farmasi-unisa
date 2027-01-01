<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmasi_e_tiket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peracikan_id')->constrained('farmasi_peracikan')->cascadeOnDelete();
            $table->unsignedBigInteger('e_resep_id')->index();
            $table->unsignedBigInteger('detail_resep_id')->index();
            $table->string('aturan_pakai');
            $table->string('petunjuk_dosis');
            $table->boolean('status_cetak')->default(false);
            $table->timestamp('tanggal_cetak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmasi_e_tiket');
    }
};