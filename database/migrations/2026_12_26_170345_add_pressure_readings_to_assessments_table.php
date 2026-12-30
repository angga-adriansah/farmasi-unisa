
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->unsignedSmallInteger('systolic')
                ->nullable()
                ->after('visit_id');

            $table->unsignedSmallInteger('diastolic')
                ->nullable()
                ->after('systolic');

            $table->dropColumn('blood_pressure');
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->decimal('blood_pressure', 6, 2)->nullable();

            $table->dropColumn(['systolic', 'diastolic']);
        });
    }
};
