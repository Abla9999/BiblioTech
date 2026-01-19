<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_livres' => Livre::count(),
            'total_utilisateurs' => User::count(),
            'total_reservations' => Reservation::count(),
            'reservations_en_attente' => Reservation::where('statut', 'en_attente')->count(),
            'reservations_validees' => Reservation::where('statut', 'validee')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}