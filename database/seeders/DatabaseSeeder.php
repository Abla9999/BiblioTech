<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Categorie;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer l'admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@bibliotheque.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Créer un utilisateur normal
        $user = User::create([
            'name' => 'Utilisateur Test',
            'email' => 'user@bibliotheque.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Créer des catégories
        $categories = [
            ['nom' => 'Roman', 'description' => 'Romans et fictions'],
            ['nom' => 'Science-Fiction', 'description' => 'Livres de science-fiction'],
            ['nom' => 'Fantasy', 'description' => 'Livres fantastiques'],
            ['nom' => 'Policier', 'description' => 'Romans policiers'],
            ['nom' => 'Biographie', 'description' => 'Biographies et mémoires'],
            ['nom' => 'Histoire', 'description' => 'Livres historiques'],
            ['nom' => 'Science', 'description' => 'Livres scientifiques'],
            ['nom' => 'Informatique', 'description' => 'Livres sur l\'informatique'],
        ];

        foreach ($categories as $categorie) {
            Categorie::create($categorie);
        }

        // Créer des livres
        $livres = [
            [
                'titre' => 'Le Petit Prince',
                'auteur' => 'Antoine de Saint-Exupéry',
                'description' => 'Un conte philosophique pour enfants',
                'date_publication' => '1943-04-06',
                'categorie_id' => 1,
                'isbn' => '9782070518724',
                'quantite_total' => 5,
                'quantite_disponible' => 5,
            ],
            [
                'titre' => '1984',
                'auteur' => 'George Orwell',
                'description' => 'Roman dystopique',
                'date_publication' => '1949-06-08',
                'categorie_id' => 2,
                'isbn' => '9782070368220',
                'quantite_total' => 3,
                'quantite_disponible' => 3,
            ],
            [
                'titre' => 'Le Seigneur des Anneaux',
                'auteur' => 'J.R.R. Tolkien',
                'description' => 'Trilogie fantastique',
                'date_publication' => '1954-07-29',
                'categorie_id' => 3,
                'isbn' => '9782266280012',
                'quantite_total' => 4,
                'quantite_disponible' => 4,
            ],
            [
                'titre' => 'Da Vinci Code',
                'auteur' => 'Dan Brown',
                'description' => 'Roman policier à suspense',
                'date_publication' => '2003-03-18',
                'categorie_id' => 4,
                'isbn' => '9782253063332',
                'quantite_total' => 6,
                'quantite_disponible' => 6,
            ],
            [
                'titre' => 'Steve Jobs',
                'auteur' => 'Walter Isaacson',
                'description' => 'Biographie de Steve Jobs',
                'date_publication' => '2011-10-24',
                'categorie_id' => 5,
                'isbn' => '9782221111908',
                'quantite_total' => 2,
                'quantite_disponible' => 2,
            ],
            [
                'titre' => 'Laravel pour les débutants',
                'auteur' => 'Jean Dupont',
                'description' => 'Guide complet pour apprendre Laravel',
                'date_publication' => '2023-01-15',
                'categorie_id' => 8,
                'isbn' => '9781234567890',
                'quantite_total' => 10,
                'quantite_disponible' => 10,
            ],
        ];

        foreach ($livres as $livre) {
            Livre::create($livre);
        }

        // Créer une réservation de test
        Reservation::create([
            'user_id' => $user->id,
            'livre_id' => 1,
            'date_debut' => now(),
            'date_fin' => now()->addDays(14),
            'statut' => 'en_attente',
            'commentaire' => 'Première réservation de test',
        ]);
    }
}