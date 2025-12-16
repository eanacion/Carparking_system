<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create System Admin
        User::create([
            'name' => 'System Administrator',
            'email' => 'sysadmin@parking.com',
            'password' => Hash::make('password'),
            'role' => 'system_admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create Parking Admin
        User::create([
            'name' => 'Parking Administrator',
            'email' => 'parkingadmin@parking.com',
            'password' => Hash::make('password'),
            'role' => 'parking_admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create Regular Users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Bob Johnson',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}