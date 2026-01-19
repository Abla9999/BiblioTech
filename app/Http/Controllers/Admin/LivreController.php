<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use App\Models\Categorie;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Livre::with('categorie');

    // Recherche
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('titre', 'like', "%{$search}%")
              ->orWhere('auteur', 'like', "%{$search}%");
        });
    }

    // Filtre par catégorie
    if ($request->has('categorie') && !empty($request->categorie)) {
        $query->where('categorie_id', $request->categorie);
    }

    // Filtre par disponibilité
    if ($request->has('disponible') && $request->disponible !== '') {
        if ($request->disponible == '1') {
            $query->where('quantite_disponible', '>', 0);
        } else {
            $query->where('quantite_disponible', '<=', 0);
        }
    }

    $livres = $query->latest()->paginate(10);

    return view('admin.livres.index', compact('livres'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all();
        return view('admin.livres.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_publication' => 'required|date',
            'categorie_id' => 'required|exists:categories,id',
            'isbn' => 'nullable|string|unique:livres',
            'quantite_total' => 'required|integer|min:1',
        ]);

        $validated['quantite_disponible'] = $validated['quantite_total'];

        Livre::create($validated);

        return redirect()->route('admin.livres.index')
            ->with('success', 'Livre créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Livre $livre)
    {
        return view('admin.livres.show', compact('livre'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livre $livre)
    {
        $categories = Categorie::all();
        return view('admin.livres.edit', compact('livre', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Livre $livre)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_publication' => 'required|date',
            'categorie_id' => 'required|exists:categories,id',
            'isbn' => 'nullable|string|unique:livres,isbn,' . $livre->id,
            'quantite_total' => 'required|integer|min:1',
        ]);

        // Calculer la nouvelle quantité disponible
        $reserves = $livre->quantite_total - $livre->quantite_disponible;
        $validated['quantite_disponible'] = max(0, $validated['quantite_total'] - $reserves);

        $livre->update($validated);

        return redirect()->route('admin.livres.index')
            ->with('success', 'Livre mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livre $livre)
    {
        // Vérifier s'il y a des réservations actives
        if ($livre->reservations()->whereIn('statut', ['en_attente', 'validee'])->exists()) {
            return redirect()->route('admin.livres.index')
                ->with('error', 'Impossible de supprimer ce livre car il a des réservations actives.');
        }

        $livre->delete();

        return redirect()->route('admin.livres.index')
            ->with('success', 'Livre supprimé avec succès.');
    }
}