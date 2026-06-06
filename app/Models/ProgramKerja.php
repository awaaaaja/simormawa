<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramKerja extends Model
{
    use HasFactory;

    protected $table = 'program_kerjas';

    protected $fillable = [
        'ormawa_id',
        'nama_program',
        'deskripsi',
        'tujuan',
        'penanggung_jawab',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'target_peserta',
        'estimasi_anggaran',
        'status',
        'periode',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'target_peserta' => 'integer',
            'estimasi_anggaran' => 'decimal:2',
            'status' => 'string',
        ];
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(Proposal::class);
    }

    public function rabs(): HasMany
    {
        return $this->hasMany(Rab::class);
    }

    public function lpjs(): HasMany
    {
        return $this->hasMany(Lpj::class);
    }

    public function kalenderKegiatans(): HasMany
    {
        return $this->hasMany(KalenderKegiatan::class);
    }
}
