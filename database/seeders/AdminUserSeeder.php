<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un utilisateur admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bibliotheque.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Créer un utilisateur normal
        User::create([
            'name' => 'Utilisateur Test',
            'email' => 'user@bibliotheque.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}