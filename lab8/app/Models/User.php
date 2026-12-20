<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    // Каждый пользователь принадлежит одной роли
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Проверяем наличие определенной роли
    public function hasRole($name): bool
    {
        return $this->role?->name === $name;
    }
    // Пользователь может иметь несколько комментариев
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}