<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Nova',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password123'),
            'role' => 'kasir'
        ]);
        
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pos.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
    }
}
