<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmasi_antrean_loket', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('e_resep_id')->nullable()->index();
            $table->unsignedBigInteger('antrean_ref_id')->nullable()->index();
            $table->string('nomor_antrean')->nullable()->index();
            $table->enum('status_panggilan', ['menunggu', 'dipanggil', 'terlewati', 'selesai'])
                ->default('menunggu')
                ->index();
            $table->unsignedTinyInteger('jumlah_lewati')->default(0); // batas maksimal <= 3
            $table->timestamp('waktu_panggil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmasi_antrean_loket');
    }
};