<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmasi_penyerahan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('e_resep_id')->unique();
            $table->unsignedBigInteger('petugas_loket_id')->nullable()->index();
            $table->boolean('identitas_cocok')->default(false);
            $table->boolean('detail_obat_cocok')->default(false);
            $table->enum('status_verifikasi', ['menunggu', 'belum_cocok', 'cocok'])->default('menunggu');
            $table->boolean('tombol_konfirmasi_aktif')->default(false);
            $table->string('e_signature_path')->nullable();
            $table->text('catatan_pio')->nullable();
            $table->timestamp('waktu_serah_terima')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmasi_penyerahan');
    }
};