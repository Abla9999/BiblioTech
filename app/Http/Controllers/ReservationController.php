<?php

namespace App\Http\Controllers;
use Carbon\Carbon;

use App\Models\Reservation;
use App\Models\Livre;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Reservation::where('date_fin', '<', Carbon::today())
    ->whereIn('statut', ['en_attente', 'validee'])
    ->update(['statut' => 'terminee']);

    $reservationActive = Auth::user()->reservations()
    ->whereIn('statut', ['en_attente', 'validee'])
    ->where('date_fin', '>=', Carbon::today())
    ->first();


        // Utiliser paginate() au lieu de reservationsPaginated()
        $reservations = Auth::user()->reservations()->with('livre')->latest()->paginate(10);
        return view('reservations.index', compact('reservations', 'reservationActive'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Livre $livre)
    {
        // Utiliser hasActiveReservation() au lieu de aReservationActive()
        if (Auth::user()->hasActiveReservation()) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous avez déjà une réservation active. Vous ne pouvez réserver qu\'un seul livre à la fois.');
        }

        // Vérifier si le livre est disponible
        if (!$livre->estDisponible()) {
            return redirect()->route('livres.index')
                ->with('error', 'Ce livre n\'est pas disponible pour le moment.');
        }

        return view('reservations.create', compact('livre'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Livre $livre)
    {
        // Vérifications
        if (Auth::user()->hasActiveReservation()) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous avez déjà une réservation active.');
        }

        if (!$livre->estDisponible()) {
            return redirect()->route('livres.index')
                ->with('error', 'Ce livre n\'est pas disponible.');
        }

        // Validation
       $validated = $request->validate(
    [
        'date_debut' => 'required|date|after_or_equal:today',
        'date_fin'   => 'required|date|after:date_debut',
        'commentaire' => 'nullable|string|max:500',
    ],
    [
        'date_fin.after' => 'La date de fin doit être après la date de début.',
    ]
);

// 🔴 Vérification MANUELLE de la durée (max 14 jours)
$dateDebut = Carbon::parse($validated['date_debut']);
$dateFin   = Carbon::parse($validated['date_fin']);

$nombreJours = $dateDebut->diffInDays($dateFin);

if ($nombreJours > 14) {
    return back()
        ->withErrors([
            'date_fin' => 'La durée de réservation ne doit pas dépasser 14 jours.'
        ])
        ->withInput();
}


        // Créer la réservation
        $reservation = Reservation::create([
            'user_id' => Auth::id(),
            'livre_id' => $livre->id,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'statut' => 'en_attente',
            'commentaire' => $validated['commentaire'] ?? null,
        ]);

        // Mettre à jour la quantité disponible
        $livre->decrement('quantite_disponible');

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation créée avec succès. En attente de validation par l\'administrateur.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        // Vérifier que l'utilisateur peut voir cette réservation
        // Utiliser isAdmin() au lieu de ->isAdmin()
        if ($reservation->user_id !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Non autorisé.');
        }

        return view('reservations.show', compact('reservation'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        // Vérifier que l'utilisateur peut annuler cette réservation
        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Non autorisé.');
        }

        // Vérifier que la réservation peut être annulée
        if (!in_array($reservation->statut, ['en_attente', 'validee'])) {
            return redirect()->route('reservations.index')
                ->with('error', 'Cette réservation ne peut pas être annulée.');
        }

        // Restaurer la quantité disponible
        if ($reservation->statut !== 'annulee') {
            $reservation->livre->increment('quantite_disponible');
        }

        // Annuler la réservation
        $reservation->update(['statut' => 'annulee']);

        return redirect()->route('reservations.index')
            ->with('success', 'Réservation annulée avec succès.');
    }
}