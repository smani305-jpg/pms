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
        // Admin
        User::create([
            'name' => 'Saran',
            'email' => 'saran@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'admin',
            'joined_at' => now(),
        ]);

        // Employee
        User::create([
            'name' => 'Mani',
            'email' => 'mani@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'employee',
            'joined_at' => now(),
        ]);
        
        $this->command->info('Users seeded successfully!');
    }
}
