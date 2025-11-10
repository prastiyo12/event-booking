<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::factory()->create([
            'name' => 'Admin One',
            'email' => 'admin1@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::factory()->create([
            'name' => 'Admin Two',
            'email' => 'admin2@example.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Organizer
        User::factory(3)->create([
            'role' => 'organizer',
            'password' => Hash::make('password'),
        ]);

        // Customer
        User::factory(10)->create([
            'role' => 'customer',
            'password' => Hash::make('password'),
        ]);
    }
}
