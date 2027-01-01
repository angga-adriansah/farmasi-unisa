<?php

namespace App\Models\Farmasi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ETiket extends Model
{
    use HasFactory;

    protected $table = 'farmasi_e_tiket';

    protected $fillable = [
        'peracikan_id',
        'e_resep_id',
        'detail_resep_id',
        'aturan_pakai',
        'petunjuk_dosis',
        'status_cetak',
        'tanggal_cetak',
    ];

    protected function casts(): array
    {
        return [
            'status_cetak' => 'boolean',
            'tanggal_cetak' => 'datetime',
        ];
    }

    public function peracikan(): BelongsTo
    {
        return $this->belongsTo(Peracikan::class, 'peracikan_id');
    }
}