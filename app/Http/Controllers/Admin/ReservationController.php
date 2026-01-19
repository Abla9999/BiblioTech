<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $query = Reservation::with(['user', 'livre']);

    // Filtre par statut
    if ($request->has('statut') && !empty($request->statut)) {
        $query->where('statut', $request->statut);
    }

    // Filtre par utilisateur
    if ($request->has('user_id') && !empty($request->user_id)) {
        $query->where('user_id', $request->user_id);
    }

    // Filtre par livre
    if ($request->has('livre_id') && !empty($request->livre_id)) {
        $query->where('livre_id', $request->livre_id);
    }

    // Filtre par date début
    if ($request->has('date_debut') && !empty($request->date_debut)) {
        $query->whereDate('date_debut', '>=', $request->date_debut);
    }

    $reservations = $query->latest()->paginate(10);

    return view('admin.reservations.index', compact('reservations'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Non utilisé - les réservations sont créées par les utilisateurs
        return redirect()->route('admin.reservations.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Non utilisé - les réservations sont créées par les utilisateurs
        return redirect()->route('admin.reservations.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'livre']);
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Valider une réservation
     */
    public function valider(Reservation $reservation)
    {
        if ($reservation->statut !== 'en_attente') {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Seules les réservations en attente peuvent être validées.');
        }

        $reservation->update(['statut' => 'validee']);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation validée avec succès.');
    }

    /**
     * Annuler une réservation (par admin)
     */
    public function annuler(Reservation $reservation)
    {
        if ($reservation->statut === 'annulee') {
            return redirect()->route('admin.reservations.index')
                ->with('error', 'Cette réservation est déjà annulée.');
        }

        // Restaurer la quantité disponible si la réservation était active
        if (in_array($reservation->statut, ['en_attente', 'validee'])) {
            $reservation->livre->increment('quantite_disponible');
        }

        $reservation->update(['statut' => 'annulee']);

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation annulée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservation $reservation)
    {
        // Restaurer la quantité disponible si nécessaire
        if (in_array($reservation->statut, ['en_attente', 'validee'])) {
            $reservation->livre->increment('quantite_disponible');
        }

        $reservation->delete();

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Réservation supprimée avec succès.');
    }
}