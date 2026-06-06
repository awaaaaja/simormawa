<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class OrmawaDivision extends Model
{
    use HasFactory;

    protected $fillable = [
        'ormawa_id',
        'name',
        'slug',
        'type',
        'description',
        'main_tasks',
        'featured_programs',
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
        static::saving(function (OrmawaDivision $division): void {
            if ($division->isDirty(['name', 'ormawa_id']) || blank($division->slug)) {
                $division->slug = static::uniqueSlug($division->name, (int) $division->ormawa_id, $division->id);
            }
        });
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(OrmawaMember::class, 'division_id');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(OrmawaProgram::class, 'division_id');
    }

    private static function uniqueSlug(string $name, int $ormawaId, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'divisi';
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
