<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'instansi',
        'username',
        'email',
        'password',
        'role',
        'last_login_at',
        'last_active_at',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'last_active_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'id_panitia');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(UserActivity::class)->latest();
    }

    public function isOnline(): bool
    {
        return $this->last_active_at && $this->last_active_at->diffInMinutes(now()) <= 5;
    }

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->role === 'superadmin') {
                $ownerEmail = env('SUPERADMIN_EMAIL', 'ceomuda@gmail.com');
                if ($user->email !== $ownerEmail) {
                    throw new \InvalidArgumentException('Role Super Admin hanya dikhususkan untuk akun pemilik sistem.');
                }
            }
        });
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'superadmin']);
    }

    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }
}
