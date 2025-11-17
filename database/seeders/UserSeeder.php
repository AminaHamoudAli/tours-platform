<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'type' => 'admin',
            'is_active' => true,
            'phone' => '777777777',
        ]);

        // Provider
        User::create([
            'name' => 'Default Provider',
            'email' => 'provider@example.com',
            'password' => Hash::make('password'),
            'type' => 'provider',
            'is_active' => true,
            'phone' => '788888888',
        ]);

        // Normal User
        User::create([
            'name' => 'Normal User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'type' => 'user',
            'is_active' => true,
            'phone' => '799999999',
        ]);
    }
}
