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
        // Default Seller Account
        User::updateOrCreate(
            ['email' => 'rifat@gmail.com'],
            [
                'name' => 'Rifat Admin',
                'password' => Hash::make('rifat123'),
                'role' => 'seller',
            ]
        );

        // Requested Admin Account
        User::updateOrCreate(
            ['email' => 'fitri@gmail.com'],
            [
                'name' => 'Fitri',
                'password' => Hash::make('fitri123'),
                'role' => 'seller',
            ]
        );
    }
}
