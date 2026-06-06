<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Rab extends Model
{
    use HasFactory;

    protected $table = 'rabs';

    protected $fillable = [
        'program_kerja_id',
        'proposal_id',
        'ormawa_id',
        'nomor_rab',
        'judul',
        'total_anggaran',
        'sumber_dana',
        'file_rab',
        'status',
        'catatan_reviewer',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'total_anggaran' => 'decimal:2',
            'status' => 'string',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Rab $rab): void {
            $rab->nomor_rab ??= static::generateNomorRab();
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

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RabItem::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function reviewLogs(): MorphMany
    {
        return $this->morphMany(ReviewLog::class, 'reviewable');
    }

    protected function totalAnggaranFormatted(): Attribute
    {
        return Attribute::get(fn (): string => 'Rp ' . number_format((float) $this->total_anggaran, 0, ',', '.'));
    }

    private static function generateNomorRab(): string
    {
        $prefix = 'RAB-' . now()->format('Ym') . '-';
        $nextNumber = static::query()
            ->where('nomor_rab', 'like', "{$prefix}%")
            ->count() + 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
