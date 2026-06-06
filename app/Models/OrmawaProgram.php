<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrmawaProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'ormawa_id',
        'division_id',
        'name',
        'slug',
        'description',
        'category',
        'period',
        'status',
        'start_date',
        'end_date',
        'cover_image',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (OrmawaProgram $program): void {
            if ($program->division_id && ! OrmawaDivision::query()
                ->whereKey($program->division_id)
                ->where('ormawa_id', $program->ormawa_id)
                ->exists()) {
                throw ValidationException::withMessages([
                    'division_id' => 'Divisi harus berasal dari ORMAWA yang sama.',
                ]);
            }

            if ($program->isDirty(['name', 'ormawa_id']) || blank($program->slug)) {
                $program->slug = static::uniqueSlug($program->name, (int) $program->ormawa_id, $program->id);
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

    private static function uniqueSlug(string $name, int $ormawaId, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'program';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('ormawa_id', $ormawaId)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
