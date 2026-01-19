<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Livre;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
{
    $user = auth()->user();

    // 1️⃣ Réservations en attente
    $reservationsEnAttente = collect();
    if ($user->reservation_alerts) {
        $reservationsEnAttente = Reservation::with(['user', 'livre'])
            ->where('statut', 'en_attente')
            ->latest()
            ->get();
    }

    // 2️⃣ Stock faible
    $livresStockBas = collect();
    if ($user->low_stock_alerts) {
        $livresStockBas = Livre::where('quantite_disponible', '<', 3)
            ->where('quantite_disponible', '>', 0)
            ->get();
    }

    // 3️⃣ Réservations expirant
    $reservationsExpirant = collect();

if ($user->reservation_alerts) {
    $reservationsExpirant = Reservation::with(['user', 'livre'])
        ->where('statut', 'validee')
        ->whereDate('date_fin', '<=', now()->addDays(2))
        ->whereDate('date_fin', '>=', now())
        ->get();
}


    // 4️⃣ Nouveaux utilisateurs
    $nouveauxUtilisateurs = collect();
    if ($user->user_registration_alerts) {
        $nouveauxUtilisateurs = User::where('notification_read', false)
            ->latest()
            ->get();
    }

    return view('admin.notifications', compact(
        'reservationsEnAttente',
        'livresStockBas',
        'reservationsExpirant',
        'nouveauxUtilisateurs'
    ));
}

    public function markAsRead($id)
    {
        return redirect()->route('admin.notifications.index')
            ->with('success', 'Notification marquée comme lue.');
    }

    public function clearAll()
    {
        return redirect()->route('admin.notifications.index')
            ->with('success', 'Toutes les notifications ont été effacées.');
    }
    
    public function updateSettings(Request $request)
{
    $user = auth()->user();

    $user->email_notifications = (bool) $request->email_notifications;
    $user->reservation_alerts = (bool) $request->reservation_alerts;
    $user->low_stock_alerts = (bool) $request->low_stock_alerts;
    $user->user_registration_alerts = (bool) $request->user_registration_alerts;

    $user->save();

    return response()->json([
        'message' => 'Paramètres enregistrés avec succès'
    ]);
}

   




}
