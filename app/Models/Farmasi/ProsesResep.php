<?php

namespace App\Models\Farmasi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProsesResep extends Model
{
    use HasFactory;

    protected $table = 'farmasi_proses_resep';

    protected $fillable = [
        'e_resep_id',
        'status_resep',
        'stok_terpotong',
    ];

    protected function casts(): array
    {
        return [
            'stok_terpotong' => 'boolean',
        ];
    }
}