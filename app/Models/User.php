<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\LockedAccount;
use App\Models\Concerns\HasEncryptionToken;
use App\Models\Traits\SensitiveDataConnections;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles, LockedAccount, HasEncryptionToken;
    use SensitiveDataConnections;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_locked',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'is_locked' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the related encryption key.
     */
    public function encryptionKey(): HasOne
    {
        return $this->hasOne(EncryptionKey::class);
    }

    /**
     * Get the current session relation.
     */
    public function session(): HasOne
    {
        return $this->hasOne(Session::class)
            ->where('id', session()->id());
    }

    /**
     * Get all related sessions.
     */
    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class)->ordered();
    }

}
