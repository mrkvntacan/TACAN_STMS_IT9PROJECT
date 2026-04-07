<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::firstOrCreate(
            ['email' => 'admin@sportstms.com'],
            [
                'name'     => 'Admin',
                'role'     => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Regular user account
        User::firstOrCreate(
            ['email' => 'user@sportstms.com'],
            [
                'name'     => 'Regular User',
                'role'     => 'user',
                'password' => Hash::make('password'),
            ]
        );
    }
}
