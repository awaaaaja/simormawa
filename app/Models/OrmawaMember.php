<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class OrmawaMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'ormawa_id',
        'division_id',
        'name',
        'nim',
        'position',
        'period',
        'photo',
        'bio',
        'instagram',
        'email',
        'phone',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (OrmawaMember $member): void {
            if ($member->division_id && ! OrmawaDivision::query()
                ->whereKey($member->division_id)
                ->where('ormawa_id', $member->ormawa_id)
                ->exists()) {
                throw ValidationException::withMessages([
                    'division_id' => 'Divisi harus berasal dari ORMAWA yang sama.',
                ]);
            }
        });
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(OrmawaDivision::class, 'division_id');
    }
}
