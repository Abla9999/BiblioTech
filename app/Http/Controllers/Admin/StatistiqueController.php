<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StatistiqueController extends Controller
{
    public function index()
    {
        // Statistiques générales
        $stats = [
            'total_livres' => Livre::count(),
            'livres_disponibles' => Livre::where('quantite_disponible', '>', 0)->count(),
            'total_utilisateurs' => User::count(),
            'utilisateurs_actifs' => User::whereHas('reservations')->count(),
            'total_reservations' => Reservation::count(),
            'reservations_en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'reservations_validees' => Reservation::where('statut', 'validee')->count(),
            'total_categories' => Categorie::count(),
        ];

        // Livres par catégorie - Format pour JavaScript
        $categories = Categorie::withCount('livres')
            ->orderBy('livres_count', 'desc')
            ->get();
        
        // Préparer les données pour le graphique
        $categorieLabels = $categories->pluck('nom')->toArray();
        $categorieData = $categories->pluck('livres_count')->toArray();

        // Réservations par mois (6 derniers mois)
        $moisLabels = [];
        $moisData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $mois = Carbon::now()->subMonths($i);
            $count = Reservation::whereYear('created_at', $mois->year)
                ->whereMonth('created_at', $mois->month)
                ->count();
            
            $moisLabels[] = $mois->locale('fr')->translatedFormat('M Y');
            $moisData[] = $count;
        }

        // Top 5 livres les plus réservés
        $livresPopulaires = Livre::withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->take(5)
            ->get();

        // Top 5 utilisateurs actifs
        $utilisateursActifs = User::withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.statistiques', compact(
            'stats',
            'categorieLabels',
            'categorieData',
            'moisLabels',
            'moisData',
            'livresPopulaires',
            'utilisateursActifs'
        ));
    }
}