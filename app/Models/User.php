<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nombres',
        'apellidos',
        'name',
        'cargo',
        'email',
        'telefono',
        'rol',
        'sistemas',
        'permisos',
        'estado',
        'avatar',
        'password',
        'must_change_password',
        'two_factor_enabled',
        'two_factor_secret',
        'password_reset_token',
        'last_password_change_at',
        'ultimo_acceso',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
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
            'sistemas' => 'array',
            'must_change_password' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'last_password_change_at' => 'datetime',
            'ultimo_acceso' => 'datetime',
        ];
    }

    /**
     * Get user initials (e.g. MR for Maurice Robbins)
     */
    public function getInitialsAttribute(): string
    {
        $parts = explode(' ', trim($this->name ?: ($this->nombres . ' ' . $this->apellidos)));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $clean = preg_replace('/[^a-zA-Z]/', '', $p);
            if (!empty($clean)) {
                $initials .= strtoupper(substr($clean, 0, 1));
            }
        }
        return $initials ?: 'PA';
    }
}
