<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmasi_peracikan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('e_resep_id')->index();
            $table->unsignedBigInteger('petugas_peracik_id')->nullable()->index();
            $table->unsignedTinyInteger('putaran_ke')->default(1);
            $table->text('catatan_racikan')->nullable();
            $table->text('alasan_perbaikan')->nullable();
            $table->enum('status_peracikan', ['proses', 'selesai', 'perbaikan'])->default('proses');
            $table->boolean('tombol_perbaiki_aktif')->default(false);
            $table->timestamp('waktu_selesai_racik')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmasi_peracikan');
    }
};