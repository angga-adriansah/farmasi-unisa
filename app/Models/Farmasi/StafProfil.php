<?php

namespace App\Models\Farmasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StafProfil extends Model
{
    use HasFactory;

    protected $table = 'farmasi_staf_profil';

    protected $fillable = [
        'user_id',
        'shift_kerja',
        'status_aktif_farmasi',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif_farmasi' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}