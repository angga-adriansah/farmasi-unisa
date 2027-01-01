<?php

namespace App\Models\Farmasi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penyerahan extends Model
{
    use HasFactory;

    protected $table = 'farmasi_penyerahan';

    protected $fillable = [
        'e_resep_id',
        'petugas_loket_id',
        'identitas_cocok',
        'detail_obat_cocok',
        'status_verifikasi',
        'tombol_konfirmasi_aktif',
        'e_signature_path',
        'catatan_pio',
        'waktu_serah_terima',
    ];

    protected function casts(): array
    {
        return [
            'identitas_cocok' => 'boolean',
            'detail_obat_cocok' => 'boolean',
            'tombol_konfirmasi_aktif' => 'boolean',
            'waktu_serah_terima' => 'datetime',
        ];
    }

    public function petugasLoket(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_loket_id');
    }
}