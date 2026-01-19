<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Export;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LivresExport;
use App\Exports\ReservationsExport;
use Barryvdh\DomPDF\Facade\Pdf;


class ExportController extends Controller
{
    public function index()
{
    // Récupère les 10 derniers exports
    $exports = \App\Models\Export::orderBy('created_at', 'desc')->take(10)->get();

    return view('admin.export', compact('exports'));
}


public function exportLivres(Request $request)
{
    $format = $request->format;

    $livres = \App\Models\Livre::all(); // tes données

    if ($format === 'csv') {
        Export::create([
        'type' => 'Livres',
        'format' => $format,
        'filtres' => 'Tous',
    ]);

        $headers = ['ID', 'Titre', 'Auteur', 'Catégorie', 'Publié le'];
        $callback = function() use ($livres, $headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            foreach ($livres as $livre) {
                fputcsv($file, [$livre->id, $livre->titre, $livre->auteur, $livre->categorie, $livre->created_at]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=livres.csv"
        ]);
    }

    if ($format === 'excel') {
        Export::create([
        'type' => 'Livres',
        'format' => $format,
        'filtres' => 'Tous', // ou le filtre que tu veux
    ]);

         return Excel::download(new LivresExport, 'livres.xlsx');
    }

  if ($format === 'pdf') {
    Export::create([
        'type' => 'Livres',
        'format' => $format,
        'filtres' => 'Tous',
    ]);
    $livres = \App\Models\Livre::all();
    $pdf = Pdf::loadView('admin.exports.livres_pdf', compact('livres'));
    return $pdf->download('livres.pdf');
    }  
}
    public function custom(Request $request)
    {
         return back()->with('success', 'Export personnalisé en cours...');
    }



    public function exportUtilisateurs()
    {
        $users = User::all();
        $csv = $this->generateCSV($users, ['ID', 'Nom', 'Email', 'Rôle', 'Créé le']);
        Export::create([
        'type' => 'Utilisateurs',
        'format' => 'CSV',   // ici c’est CSV, change si tu ajoute Excel/PDF
        'filtres' => 'Tous', // ou autre filtre si nécessaire
    ]);
        
        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="utilisateurs_' . date('Y-m-d') . '.csv"'
        ]);
    }
   public function exportReservations(Request $request)
{
    $format = $request->format; // excel | pdf | csv

    $reservations = Reservation::all(); // récupère toutes les réservations

    // CSV
    if ($format === 'csv') {
        Export::create([
        'type' => 'Livres',
        'format' => $format,
        'filtres' => 'Tous',
    ]);
        $headers = ['ID', 'Livre', 'Utilisateur', 'Date de réservation', 'Statut'];
        $callback = function() use ($reservations, $headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);

            foreach ($reservations as $res) {
                fputcsv($file, [
                    $res->id,
                    $res->livre->titre ?? 'N/A',   // si relation livre existe
                    $res->user->name ?? 'N/A',     // si relation user existe
                    $res->date_debut->format('d/m/Y')
. ' au ' .
$res->date_fin->format('d/m/Y')
. ' - ' .
$res->created_at->format('H:i'),


                    $res->statut
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=reservations.csv"
        ]);
    }

    // Excel
    if ($format === 'excel') {
        Export::create([
        'type' => 'Livres',
        'format' => $format,
        'filtres' => 'Tous', // ou le filtre que tu veux
    ]);
        return Excel::download(new ReservationsExport, 'reservations.xlsx');
    }

    // PDF
    if ($format === 'pdf') {
        Export::create([
        'type' => 'Livres',
        'format' => $format,
        'filtres' => 'Tous',
    ]);
        $pdf = Pdf::loadView('admin.exports.reservations_pdf', compact('reservations'));
        return $pdf->download('reservations.pdf');
    }

    // PAR DÉFAUT : CSV
    return response()->stream($callback, 200, [
        "Content-Type" => "text/csv",
        "Content-Disposition" => "attachment; filename=reservations.csv"
    ]);
}
    private function generateCSV($data, $headers)
    {
        $output = fopen('php://temp', 'w');
        fputcsv($output, $headers);

        foreach ($data as $item) {
            if ($item instanceof Livre) {
                $row = [
                    $item->id,
                    $item->titre,
                    $item->auteur,
                    $item->categorie->nom,
                    $item->quantite_total,
                    $item->quantite_disponible,
                    $item->isbn
                ];
            } elseif ($item instanceof User) {
                $row = [
                    $item->id,
                    $item->name,
                    $item->email,
                    $item->role,
                    $item->created_at->format('Y-m-d')
                ];
            } elseif ($item instanceof Reservation) {
                $row = [
                    $item->id,
                    $item->user->name,
                    $item->livre->titre,
                    $item->date_debut->format('Y-m-d'),
                    $item->date_fin->format('Y-m-d'),
                    $item->statut,
                    $item->created_at->format('Y-m-d H:i')
                ];
            }
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }
}