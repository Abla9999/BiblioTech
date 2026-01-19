<?php
namespace App\Exports;

use App\Models\Reservation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReservationsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Reservation::all()->map(function($res) {
            return [
                'id' => $res->id,
                'livre' => $res->livre->titre ?? 'N/A',
                'utilisateur' => $res->user->name ?? 'N/A',
                'date_reservation' => $res->date_debut->format('d/m/Y')
. ' au ' .
$res->date_fin->format('d/m/Y')
. ' - ' .
$res->created_at->format('H:i'),

                'statut' => $res->statut
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Livre', 'Utilisateur', 'Date de réservation', 'Statut'];
    }
}
