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
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'jenis_ormawa' => 'string',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Ormawa $ormawa): void {
            if ($ormawa->isDirty('nama')) {
                $ormawa->slug = static::uniqueSlug($ormawa->nama, $ormawa->id);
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
}
