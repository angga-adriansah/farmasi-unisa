
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            $table->date('visit_date');
            $table->string('service_destination');
            $table->text('complaint')->nullable();

            // Nomor antrean berasal dari modul Kelompok 7.
            $table->string('queue_number')->nullable();

            $table->enum('registration_status', [
                'terdaftar',
                'diproses',
                'selesai',
                'batal'
            ])->default('terdaftar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
