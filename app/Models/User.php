<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nim',
        'email',
        'foto',
        'jurusan',
        'semester',
        'angkatan',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }

    public function materi()
    {
        return $this->hasMany(Materi::class);
    }

    public function catatan()
    {
        return $this->hasMany(Catatan::class);
    }
}