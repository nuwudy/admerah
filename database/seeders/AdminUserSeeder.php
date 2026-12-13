<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admerahcare@gmail.com'],
            [
                'name' => 'ADMERAH Admin',
                'password' => Hash::make('Amter224'),
                'email_verified_at' => now(),
            ]
        );
    }
}
