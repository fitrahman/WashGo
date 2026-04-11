<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Pesanan;

class User extends Authenticatable
{
    use Notifiable, HasFactory; 

    protected $fillable = [
        'name',
        'email', 
        'password',
        'phone',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password'  => 'hashed',
        'is_active' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }

    public function pesananSebagaiPelanggan()
    {
        return $this->hasMany(Pesanan::class, 'pelanggan_id');
    }

    public function pesananSebagaiKaryawan()
    {
        return $this->hasMany(Pesanan::class, 'karyawan_id');
    }
}