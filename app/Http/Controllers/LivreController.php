<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LivreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Livre::with('categorie')
    ->withCount(['reservations as reservations_count' => function ($q) {
        $q->where('statut', 'validee'); // ou le statut qui indique qu'un livre est réservé
    }]);


        // Recherche par titre ou auteur
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                  ->orWhere('auteur', 'like', "%{$search}%");
            });
        }

        // Filtre par catégorie
        if ($request->has('categorie')) {
            $query->where('categorie_id', $request->categorie);
        }

        // Tri
        if ($request->has('tri')) {
            switch ($request->tri) {
                case 'ancien':
                    $query->orderBy('date_publication', 'asc');
                    break;
                case 'titre_asc':
                    $query->orderBy('titre', 'asc');
                    break;
                case 'titre_desc':
                    $query->orderBy('titre', 'desc');
                    break;
                case 'disponible':
                    $query->orderBy('quantite_disponible', 'desc');
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        // Nombre de résultats par page
        $perPage = $request->has('par_page') ? $request->par_page : 12;
        if ($perPage === 'all') {
            $livres = $query->get();
        } else {
            $livres = $query->paginate($perPage);
        }
        foreach ($livres as $livre) {
    $livre->est_disponible = $livre->quantite_disponible > $livre->reservations_count;
}


        $categories = Categorie::all();

        return view('livres.index', compact('livres', 'categories'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Livre $livre)
    {
        $hasActiveReservation = Auth::check() ? Auth::user()->hasActiveReservation() : false;
        
        // Livres similaires (même catégorie)
        $livresSimilaires = Livre::where('categorie_id', $livre->categorie_id)
            ->where('id', '!=', $livre->id)
            ->where('quantite_disponible', '>', 0)
            ->limit(4)
            ->get();
        
        return view('livres.show', compact('livre', 'hasActiveReservation', 'livresSimilaires'));
    }
}