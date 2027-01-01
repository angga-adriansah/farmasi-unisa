<?php

namespace App\Models\Farmasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peracikan extends Model
{
    use HasFactory;

    protected $table = 'farmasi_peracikan';

    protected $fillable = [
        'e_resep_id',
        'petugas_peracik_id',
        'putaran_ke',
        'catatan_racikan',
        'alasan_perbaikan',
        'status_peracikan',
        'tombol_perbaiki_aktif',
        'waktu_selesai_racik',
    ];

    protected function casts(): array
    {
        return [
            'putaran_ke' => 'integer',
            'tombol_perbaiki_aktif' => 'boolean',
            'waktu_selesai_racik' => 'datetime',
        ];
    }

    public function petugasPeracik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_peracik_id');
    }

    public function eTiket(): HasMany
    {
        return $this->hasMany(ETiket::class, 'peracikan_id');
    }
}
