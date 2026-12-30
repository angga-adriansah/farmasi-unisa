<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom ID Kunjungan yang unik.
        Schema::table('visits', function (Blueprint $table) {
            $table->string('id_kunjungan', 30)
                ->nullable()
                ->unique()
                ->after('id');
        });

        // Mengisi ID Kunjungan untuk data kunjungan yang sudah ada.
        $visits = DB::table('visits')
            ->whereNull('id_kunjungan')
            ->orderBy('id')
            ->get();

        foreach ($visits as $visit) {
            $year = date('Y', strtotime($visit->visit_date));

            $kode = 'KJ-' . $year . '-' . str_pad(
                $visit->id,
                6,
                '0',
                STR_PAD_LEFT
            );

            DB::table('visits')
                ->where('id', $visit->id)
                ->update([
                    'id_kunjungan' => $kode,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropUnique(['id_kunjungan']);
            $table->dropColumn('id_kunjungan');
        });
    }
};