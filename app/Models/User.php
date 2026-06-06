<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'ormawa_id',
        'name',
        'email',
        'password',
        'status',
        'last_login_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isAdminKemahasiswaan(): bool
    {
        return $this->hasAnyRole(['kemahasiswaan', 'lkpka']);
    }

    public function isAdminLkpka(): bool
    {
        return $this->hasRole('lkpka');
    }

    public function isAdminMpm(): bool
    {
        return $this->hasRole('mpm');
    }

    public function isAdminBem(): bool
    {
        return $this->hasRole('bem');
    }

    public function isAdminOrmawa(): bool
    {
        return $this->hasRole('admin_ormawa');
    }

    public function isReviewer(): bool
    {
        return $this->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']);
    }

    public function canManageAllOrmawa(): bool
    {
        return $this->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->status
            && $this->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem', 'admin_ormawa']);
    }
}
