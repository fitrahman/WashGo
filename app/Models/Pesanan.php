<?php
// app/Models/Pesanan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'order_code', 'pelanggan_id', 'karyawan_id', 'paket_id',
        'status', 'latitude', 'longitude', 'alamat',
        'total_harga', 'tipe', 'scheduled_at', 'selesai_at', 'catatan',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'selesai_at'   => 'datetime',
        'total_harga'  => 'decimal:2',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    public function karyawan()
    {
        return $this->belongsTo(User::class, 'karyawan_id');
    }

    public function paket()
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_id');
    }

    public function getBadgeColorAttribute(): string
    {
        return match($this->status) {
            'pending'          => 'orange',
            'dikonfirmasi'     => 'blue',
            'dalam_perjalanan' => 'purple',
            'tiba'             => 'teal',
            'selesai'          => 'green',
            'dibatalkan'       => 'red',
            default            => 'gray',
        };
    }

    public function getLabelStatusAttribute(): string
    {
        return match($this->status) {
            'pending'          => 'Menunggu',
            'dikonfirmasi'     => 'Dikonfirmasi',
            'dalam_perjalanan' => 'Dalam Perjalanan',
            'tiba'             => 'Tiba di Lokasi',
            'selesai'          => 'Selesai',
            'dibatalkan'       => 'Dibatalkan',
            default            => $this->status,
        };
    }
}