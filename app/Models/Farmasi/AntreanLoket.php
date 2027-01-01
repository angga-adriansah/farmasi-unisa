<?php

namespace App\Models\Farmasi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntreanLoket extends Model
{
    use HasFactory;

    protected $table = 'farmasi_antrean_loket';

    protected $fillable = [
        'e_resep_id',
        'antrean_ref_id',
        'nomor_antrean',
        'status_panggilan',
        'jumlah_lewati',
        'waktu_panggil',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_lewati' => 'integer',
            'waktu_panggil' => 'datetime',
        ];
    }
}