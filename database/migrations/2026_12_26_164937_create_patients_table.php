
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            $table->string('medical_record_no')->nullable()->unique();
            $table->string('nik', 16)->nullable()->unique();

            $table->string('full_name');
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['L', 'P'])->nullable();

            $table->text('address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('emergency_phone', 20)->nullable();

            $table->enum('patient_category', [
                'umum',
                'bpjs',
                'civitas'
            ])->default('umum');

            $table->string('occupation_status')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
