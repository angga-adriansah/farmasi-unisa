<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmasi_proses_resep', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('e_resep_id')->unique();
            $table->enum('status_resep', ['menunggu', 'diracik', 'siap_serah', 'perbaikan', 'selesai'])
                ->default('menunggu')
                ->index();
            $table->boolean('stok_terpotong')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmasi_proses_resep');
    }
};
