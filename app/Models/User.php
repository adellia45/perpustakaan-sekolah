<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'nisn', 'kelas', 'email', 'password', 'role',
        'no_hp', 'alamat', 'foto',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class);
    }
}