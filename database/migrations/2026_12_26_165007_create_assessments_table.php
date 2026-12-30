
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            $table->foreignId('visit_id')
                ->unique()
                ->constrained('visits')
                ->cascadeOnDelete();

            $table->decimal('blood_pressure', 6, 2)->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->integer('pulse_rate')->nullable();
            $table->integer('oxygen_saturation')->nullable();

            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->integer('respiratory_rate')->nullable();

            $table->text('allergy_drugs')->nullable();
            $table->text('allergy_foods')->nullable();
            $table->text('previous_diseases')->nullable();
            $table->text('medication_history')->nullable();

            $table->dateTime('assessment_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
