<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;
use Carbon\Carbon;

class AnnulerReservationsEnAttente extends Command
{
    protected $signature = 'reservations:annuler-attente';
    protected $description = 'Annule automatiquement les réservations en attente dépassant 14 jours';

    public function handle()
    {
        $today = Carbon::today();

        // Sélectionner toutes les réservations en attente dépassant 14 jours
        $reservations = Reservation::where('statut', 'en_attente')
            ->whereDate('date_debut', '<', $today->subDays(14))
            ->get();

        foreach ($reservations as $reservation) {
            $reservation->update(['statut' => 'annulee']);

            // Restaurer la quantité du livre
            $reservation->livre->increment('quantite_disponible');
        }

        $this->info($reservations->count() . ' réservation(s) annulée(s) automatiquement.');
    }
}
