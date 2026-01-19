<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LivreController as AdminLivreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\CategorieController as AdminCategorieController;
use App\Http\Controllers\Admin\StatistiqueController as AdminStatistiqueController;
use App\Http\Controllers\Admin\ExportController as AdminExportController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\LivreController;
use App\Http\Controllers\ReservationController;

// Page d'accueil publique
Route::get('/', [HomeController::class, 'index'])->name('home');




// Routes d'authentification (Breeze gère déjà ces routes dans auth.php)
// NE PAS les redéfinir ici car elles sont déjà dans auth.php

// Dashboard - redirection selon le rôle
Route::get('/dashboard', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            // Utilisateur normal : rediriger vers la page d'accueil OU dashboard user
            return view('dashboard'); // <- C'est le dashboard utilisateur
        }
    }
    return redirect()->route('login');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Routes pour les livres (CRUD complet)
    Route::resource('livres', AdminLivreController::class);
    
    // Routes pour les utilisateurs (CRUD complet)
    Route::resource('users', AdminUserController::class);
    
    // Routes pour les catégories
    Route::resource('categories', AdminCategorieController::class);
    
    // Routes pour les réservations
    Route::resource('reservations', AdminReservationController::class)->except(['create', 'store', 'edit', 'update']);
    Route::post('/reservations/{reservation}/valider', [AdminReservationController::class, 'valider'])->name('reservations.valider');
    Route::post('/reservations/{reservation}/annuler', [AdminReservationController::class, 'annuler'])->name('reservations.annuler');
    
    // Statistiques
    Route::get('/statistiques', [AdminStatistiqueController::class, 'index'])->name('statistiques');
    
    // Export
    Route::get('/export', [AdminExportController::class, 'index'])->name('export');
    Route::get('/export/livres', [AdminExportController::class, 'exportLivres'])->name('export.livres');
    Route::get('/export/utilisateurs', [AdminExportController::class, 'exportUtilisateurs'])->name('export.utilisateurs');
    Route::get('/export/reservations', [AdminExportController::class, 'exportReservations'])->name('export.reservations');
    Route::post('/export/custom', [AdminExportController::class, 'custom'])
    ->name('export.custom');

  
    
    // Notifications
    
    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/clear', [AdminNotificationController::class, 'clearAll'])->name('notifications.clear');
    Route::post('/notifications/settings',
    [AdminNotificationController::class, 'updateSettings']
)->name('notifications.settings');




});

// Routes pour les utilisateurs normaux
Route::middleware(['auth', 'user'])->group(function () {
    // Livres (consultation seulement)
    Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
    Route::get('/livres/{livre}', [LivreController::class, 'show'])->name('livres.show');
    
    // Réservations (CRUD limité)
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create/{livre}', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations/store/{livre}', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
});

// Routes Breeze pour l'authentification
require __DIR__.'/auth.php';