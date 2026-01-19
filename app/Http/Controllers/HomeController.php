<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Categorie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Afficher la page d'accueil
     */
    public function index()
    {
        // Récupérer les livres les plus récents
        $nouveauxLivres = Livre::where('quantite_disponible', '>', 0)
            ->with('categorie')
            ->latest()
            ->take(4)
            ->get();
        
        // Récupérer les livres les plus populaires (ceux avec le plus de réservations)
        $livresPopulaires = Livre::withCount('reservations')
            ->where('quantite_disponible', '>', 0)
            ->orderBy('reservations_count', 'desc')
            ->take(4)
            ->get();
        
        // Statistiques générales
        $stats = [
            'total_livres' => Livre::count(),
            'livres_disponibles' => Livre::where('quantite_disponible', '>', 0)->count(),
            'total_categories' => Categorie::count(),
        ];
        
        return view('home', compact('nouveauxLivres', 'livresPopulaires', 'stats'));
    }
}