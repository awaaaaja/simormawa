<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ormawa extends Model
{
    use HasFactory;

    protected $table = 'ormawas';

    protected $fillable = [
        'nama',
        'slug',
        'jenis_ormawa',
        'fakultas',
        'program_studi',
        'logo',
        'deskripsi',
        'visi',
        'misi',
        'ketua',
        'kontak',
        'email',
        'instagram',
        'periode',
        'sk_kepengurusan',
        'status',
        'name',
        'type',
        'short_description',
        'description',
        'vision',
        'mission',
        'objectives',
        'banner',
        'address',
        'phone',
        'website',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'is_active' => 'boolean',
            'jenis_ormawa' => 'string',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Ormawa $ormawa): void {
            static::syncAlias($ormawa, 'name', 'nama');
            static::syncAlias($ormawa, 'type', 'jenis_ormawa');
            static::syncAlias($ormawa, 'description', 'deskripsi');
            static::syncAlias($ormawa, 'vision', 'visi');
            static::syncAlias($ormawa, 'mission', 'misi');
            static::syncAlias($ormawa, 'phone', 'kontak');
            static::syncAlias($ormawa, 'is_active', 'status', true);

            if ($ormawa->isDirty(['nama', 'name']) || blank($ormawa->slug)) {
                $ormawa->slug = static::uniqueSlug($ormawa->name ?: $ormawa->nama, $ormawa->id);
            }
        });
    }

    public function pengurus(): HasMany
    {
        return $this->hasMany(Pengurus::class);
    }

    public function programKerjas(): HasMany
    {
        return $this->hasMany(ProgramKerja::class);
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

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function divisions(): HasMany
    {
        return $this->hasMany(OrmawaDivision::class)->orderBy('sort_order')->orderBy('name');
    }

    public function members(): HasMany
    {
        return $this->hasMany(OrmawaMember::class)->orderBy('sort_order')->orderBy('name');
    }

    public function programs(): HasMany
    {
        return $this->hasMany(OrmawaProgram::class)->latest('start_date');
    }

    private static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private static function syncAlias(Ormawa $ormawa, string $primary, string $legacy, mixed $default = null): void
    {
        if ($ormawa->isDirty($primary)) {
            $ormawa->{$legacy} = $ormawa->{$primary};

            return;
        }

        if ($ormawa->isDirty($legacy)) {
            $ormawa->{$primary} = $ormawa->{$legacy};

            return;
        }

        $ormawa->{$primary} ??= $ormawa->{$legacy} ?? $default;
        $ormawa->{$legacy} ??= $ormawa->{$primary} ?? $default;
    }
}
