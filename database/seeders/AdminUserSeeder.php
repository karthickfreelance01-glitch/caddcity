<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@caddcity.com'],
            ['name' => 'CADD CITY Admin', 'password' => 'Admin@123'] // hashed by the User model cast. Change it after first login.
        );
    }
}
