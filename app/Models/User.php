<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model pengguna aplikasi GymBook (Admin dan Member Gym).
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role
 * @property string|null $phone
 */
#[Fillable(['name', 'email', 'password', 'role', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Konstanta peran pengguna yang tersedia di sistem.
     */
    public const ROLE_ADMIN = 'admin';

    public const ROLE_USER = 'user';

    /**
     * Menentukan casting atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi satu-ke-banyak ke seluruh reservasi milik pengguna.
     *
     * @return HasMany<Reservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Memeriksa apakah pengguna memiliki peran Administrator.
     *
     * @return bool True jika pengguna adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Memeriksa apakah pengguna memiliki peran Member biasa.
     *
     * @return bool True jika pengguna adalah member.
     */
    public function isMember(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    /**
     * Mengembalikan label peran dalam bahasa Indonesia.
     *
     * @return string Label peran pengguna.
     */
    public function roleLabel(): string
    {
        return $this->isAdmin() ? 'Administrator' : 'Member';
    }
}
