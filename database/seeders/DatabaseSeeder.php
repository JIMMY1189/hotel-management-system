<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hotel.com'],
            [
                'name' => 'Hotel Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'frontdesk@hotel.com'],
            [
                'name' => 'Front Desk Staff',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
            ]
        );

        User::updateOrCreate(
            ['email' => 'housekeeping@hotel.com'],
            [
                'name' => 'Housekeeping Staff',
                'password' => Hash::make('password'),
                'role' => 'housekeeping',
            ]
        );
    }
}