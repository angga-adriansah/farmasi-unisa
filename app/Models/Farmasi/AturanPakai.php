<?php

namespace App\Models\Farmasi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AturanPakai extends Model
{
    use HasFactory;

    protected $table = 'farmasi_aturan_pakai';

    protected $fillable = [
        'kode_aturan',
        'label_aturan_pakai',
        'petunjuk_dosis_default',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }
}