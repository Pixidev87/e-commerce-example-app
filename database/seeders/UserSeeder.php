<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test Admin',
            'email' => 'test.admin@example.com',
            'password' => Hash::make('Password1234'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Test Customer',
            'email' => 'test.customer@example.com',
            'password' => Hash::make('Password1234'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);
    }
}
