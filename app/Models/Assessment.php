<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'patient_id',
        'visit_id',
        'systolic',
        'diastolic',
        'temperature',
        'pulse_rate',
        'oxygen_saturation',
        'weight_kg',
        'height_cm',
        'respiratory_rate',
        'allergy_drugs',
        'allergy_foods',
        'previous_diseases',
        'medication_history',
        'assessment_date',
    ];

    protected function casts(): array
    {
        return [
            'assessment_date' => 'datetime',
            'temperature' => 'decimal:1',
            'weight_kg' => 'decimal:2',
            'height_cm' => 'decimal:2',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }
}
