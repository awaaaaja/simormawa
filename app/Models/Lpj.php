<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Lpj extends Model
{
    use HasFactory;

    protected $table = 'lpjs';

    protected $fillable = [
        'program_kerja_id',
        'proposal_id',
        'rab_id',
        'ormawa_id',
        'nomor_lpj',
        'judul',
        'ringkasan_kegiatan',
        'jumlah_peserta',
        'realisasi_anggaran',
        'kendala',
        'evaluasi',
        'file_lpj',
        'file_bukti_pengeluaran',
        'status',
        'catatan_reviewer',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_peserta' => 'integer',
            'realisasi_anggaran' => 'decimal:2',
            'status' => 'string',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Lpj $lpj): void {
            $lpj->nomor_lpj ??= static::generateNomorLpj();
        });
    }

    public function programKerja(): BelongsTo
    {
        return $this->belongsTo(ProgramKerja::class);
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }

    public function rab(): BelongsTo
    {
        return $this->belongsTo(Rab::class);
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function dokumentasis(): HasMany
    {
        return $this->hasMany(Dokumentasi::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function reviewLogs(): MorphMany
    {
        return $this->morphMany(ReviewLog::class, 'reviewable');
    }

    private static function generateNomorLpj(): string
    {
        $prefix = 'LPJ-' . now()->format('Ym') . '-';
        $nextNumber = static::query()
            ->where('nomor_lpj', 'like', "{$prefix}%")
            ->count() + 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
