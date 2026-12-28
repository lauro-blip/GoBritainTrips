<?php

namespace App\Models;

use App\Support\AdminRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdminUser extends Authenticatable
{
    protected $guarded = [];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'last_login_at' => 'datetime'];
    }

    public function hasAbility(string $ability): bool
    {
        return AdminRoles::allows($this->role, $ability);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function roleLabel(): string
    {
        return AdminRoles::label($this->role);
    }

    /** Find an account by email or username (both case-insensitive). */
    public static function findByLogin(string $login): ?self
    {
        $login = trim($login);
        if ($login === '') {
            return null;
        }
        $column = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        return static::whereRaw("lower($column) = ?", [mb_strtolower($login)])->first();
    }
}
