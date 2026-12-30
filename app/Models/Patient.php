<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $connection = 'mysql';

    protected $fillable = [
        'medical_record_no',
        'nik',
        'full_name',
        'birth_date',
        'gender',
        'address',
        'phone',
        'emergency_phone',
        'patient_category',
        'occupation_status',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }
}
