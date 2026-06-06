<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Proposal extends Model
{
    use HasFactory;

    protected $table = 'proposals';

    protected $fillable = [
        'program_kerja_id',
        'ormawa_id',
        'nomor_pengajuan',
        'judul',
        'dana_diajukan',
        'dana_disetujui',
        'tanggal_kegiatan',
        'tujuan_kegiatan',
        'alasan_pengajuan_dana',
        'file_proposal',
        'status',
        'catatan_reviewer',
        'revisi_ke',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
        'reviewed_by_role',
        'approved_at',
        'rejected_at',
        'revision_requested_at',
    ];

    protected function casts(): array
    {
        return [
            'dana_diajukan' => 'decimal:2',
            'dana_disetujui' => 'decimal:2',
            'tanggal_kegiatan' => 'date',
            'status' => 'string',
            'revisi_ke' => 'integer',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'revision_requested_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Proposal $proposal): void {
            $proposal->nomor_pengajuan ??= static::generateNomorPengajuan();
        });
    }

    public function programKerja(): BelongsTo
    {
        return $this->belongsTo(ProgramKerja::class);
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function reviewLogs(): HasMany
    {
        return $this->hasMany(ReviewLog::class, 'reviewable_id')
            ->where('reviewable_type', self::class);
    }

    public function reviewLogsMorph(): MorphMany
    {
        return $this->morphMany(ReviewLog::class, 'reviewable');
    }

    public function getDanaDiajukanFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->dana_diajukan, 0, ',', '.');
    }

    public function getDanaDisetujuiFormattedAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->dana_disetujui, 0, ',', '.');
    }

    public function isEditableByOrmawa(): bool
    {
        return in_array($this->status, ['Draft', 'Revisi'], true);
    }

    public function isWaitingReview(): bool
    {
        return in_array($this->status, ['Diajukan', 'Dalam Review'], true);
    }

    public function canBeReviewedBy(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'kemahasiswaan', 'mpm']);
    }

    public function markAsSubmitted(): void
    {
        $this->forceFill([
            'status' => 'Diajukan',
            'submitted_at' => now(),
            'approved_at' => null,
            'rejected_at' => null,
            'revision_requested_at' => null,
        ])->save();
    }

    public function markAsRevision(?string $catatan): void
    {
        $this->forceFill([
            'status' => 'Revisi',
            'revisi_ke' => $this->revisi_ke + 1,
            'catatan_reviewer' => $catatan,
            'reviewed_at' => now(),
            'revision_requested_at' => now(),
        ])->save();
    }

    public function markAsApproved(float $danaDisetujui, ?string $catatan): void
    {
        $this->forceFill([
            'status' => 'Disetujui',
            'dana_disetujui' => $danaDisetujui,
            'catatan_reviewer' => $catatan,
            'reviewed_at' => now(),
            'approved_at' => now(),
        ])->save();
    }

    public function markAsRejected(?string $catatan): void
    {
        $this->forceFill([
            'status' => 'Ditolak',
            'catatan_reviewer' => $catatan,
            'reviewed_at' => now(),
            'rejected_at' => now(),
        ])->save();
    }

    private static function generateNomorPengajuan(): string
    {
        $prefix = 'PROP-' . now()->format('Ym') . '-';
        $nextNumber = static::query()
            ->where('nomor_pengajuan', 'like', "{$prefix}%")
            ->count() + 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
