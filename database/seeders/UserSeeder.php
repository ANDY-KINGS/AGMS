<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@agms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Staff User
        User::create([
            'name' => 'Staff Member',
            'email' => 'staff@agms.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Create additional staff members
        User::create([
            'name' => 'John Mechanic',
            'email' => 'john@agms.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        User::create([
            'name' => 'Jane Receptionist',
            'email' => 'jane@agms.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);
    }
}
