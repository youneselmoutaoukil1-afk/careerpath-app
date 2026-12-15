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
            ['email' => 'user@example.com'],
            [
                'name' => 'Etudiant Test',
                'password' => Hash::make('UserPass123!'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrateur Test',
                'password' => Hash::make('AdminPass123!'),
                'role' => 'admin',
            ]
        );
    }
}
