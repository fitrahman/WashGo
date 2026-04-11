<?php
// database/seeders/AdminSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Administrator',
            'email'     => 'admin@washgo.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'is_active' => true,
            'phone'     => '081234567890',
        ]);
    }
}