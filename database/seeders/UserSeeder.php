<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@carwash.test'],
            ['name' => 'Admin', 'password' => Hash::make('password123'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'staff1@carwash.test'],
            ['name' => 'Staff One', 'password' => Hash::make('password123'), 'role' => 'staff']
        );

        User::updateOrCreate(
            ['email' => 'staff2@carwash.test'],
            ['name' => 'Staff Two', 'password' => Hash::make('password123'), 'role' => 'staff']
        );
    }
}
