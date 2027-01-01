<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmasi_aturan_pakai', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aturan')->unique();
            $table->string('label_aturan_pakai');
            $table->string('petunjuk_dosis_default');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmasi_aturan_pakai');
    }
};