@extends('layouts.admin')

@section('header')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-2">Tableau de Bord Admin</h1>
        <p class="text-muted mb-0">Bienvenue, {{ Auth::user()->name }}. Voici l'aperçu de votre bibliothèque.</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-primary mt-3 mt-md-0">
        <i class="fas fa-globe me-2"></i>Voir le site public
    </a>
</div>
@endsection

@section('content')
<!-- Statistiques -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">Total Livres</p>
                        <h2 class="fw-bold mb-0">{{ $stats['total_livres'] }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-book fs-4"></i>
                    </div>
                </div>
                <a href="{{ route('admin.livres.index') }}" class="text-white text-decoration-none d-block mt-3">
                    <small>Gérer les livres <i class="fas fa-arrow-right ms-1"></i></small>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white shadow stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">Utilisateurs</p>
                        <h2 class="fw-bold mb-0">{{ $stats['total_utilisateurs'] }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-users fs-4"></i>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-white text-decoration-none d-block mt-3">
                    <small>Gérer les utilisateurs <i class="fas fa-arrow-right ms-1"></i></small>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white shadow stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">Réservations</p>
                        <h2 class="fw-bold mb-0">{{ $stats['total_reservations'] }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-calendar-check fs-4"></i>
                    </div>
                </div>
                <a href="{{ route('admin.reservations.index') }}" class="text-white text-decoration-none d-block mt-3">
                    <small>Voir toutes <i class="fas fa-arrow-right ms-1"></i></small>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white shadow stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">En Attente</p>
                        <h2 class="fw-bold mb-0">{{ $stats['reservations_en_attente'] }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-clock fs-4"></i>
                    </div>
                </div>
                <a href="{{ route('admin.reservations.index', ['statut' => 'en_attente']) }}" class="text-white text-decoration-none d-block mt-3">
                    <small>Valider maintenant <i class="fas fa-arrow-right ms-1"></i></small>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="card shadow mb-4">
    <div class="card-body">
        <h5 class="card-title fw-bold mb-4">Actions rapides</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('admin.livres.create') }}" class="card border text-decoration-none hover-shadow">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-plus text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-primary mb-1">Ajouter un livre</h6>
                            <p class="text-muted small mb-0">Nouveau livre</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('admin.users.create') }}" class="card border text-decoration-none hover-shadow">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-user-plus text-success"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-success mb-1">Ajouter un utilisateur</h6>
                            <p class="text-muted small mb-0">Nouveau compte</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('admin.reservations.index') }}" class="card border text-decoration-none hover-shadow">
                    <div class="card-body d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-tasks text-info"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-info mb-1">Gérer réservations</h6>
                            <p class="text-muted small mb-0">Voir & valider</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Réservations récentes -->
<div class="card shadow">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-bold mb-0">Réservations récentes</h5>
            <a href="{{ route('admin.reservations.index') }}" class="btn btn-link text-decoration-none">
                Voir toutes <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Utilisateur</th>
                        <th>Livre</th>
                        <th>Dates</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $reservations = \App\Models\Reservation::with(['user', 'livre'])
                            ->latest()
                            ->take(5)
                            ->get();
                    @endphp
                    
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $reservation->user->name }}</div>
                                        <div class="text-muted small">{{ $reservation->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $reservation->livre->titre }}</div>
                                <div class="text-muted small">{{ $reservation->livre->auteur }}</div>
                            </td>
                            <td>
                                <div>{{ $reservation->date_debut->format('d/m/Y') }}</div>
                                <div class="text-muted small">au {{ $reservation->date_fin->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                @if($reservation->statut == 'en_attente')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i> En attente
                                    </span>
                                @elseif($reservation->statut == 'validee')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i> Validée
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i> Annulée
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                       class="btn btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($reservation->statut == 'en_attente')
                                        <form action="{{ route('admin.reservations.valider', $reservation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success" title="Valider">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fs-1 mb-3"></i>
                                <p class="mb-0">Aucune réservation pour le moment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Graphiques et statistiques avancées -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">📈 Statistiques des réservations</h5>
                <div class="row">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 fw-bold text-primary">
                                {{ \App\Models\Reservation::whereMonth('created_at', now()->month)->count() }}
                            </div>
                            <p class="text-muted small">Ce mois</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="display-6 fw-bold text-success">
                                {{ \App\Models\Reservation::whereDate('created_at', today())->count() }}
                            </div>
                            <p class="text-muted small">Aujourd'hui</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">📊 Répartition par catégorie</h5>
                <div class="list-group list-group-flush">
                    @foreach(\App\Models\Categorie::withCount('livres')->orderBy('livres_count', 'desc')->limit(5)->get() as $categorie)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $categorie->nom }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $categorie->livres_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Panel de contrôle rapide -->
<div class="card shadow mt-4">
    <div class="card-header bg-dark text-white">
        <h5 class="card-title fw-bold mb-0">⚙️ Contrôle rapide</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <a href="{{ route('admin.livres.create') }}" class="btn btn-outline-primary w-100">
                    <i class="fas fa-book me-2"></i>Nouveau livre
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.users.create') }}" class="btn btn-outline-success w-100">
                    <i class="fas fa-user-plus me-2"></i>Nouvel utilisateur
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-info w-100">
                    <i class="fas fa-folder-plus me-2"></i>Nouvelle catégorie
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-warning w-100">
                    <i class="fas fa-tasks me-2"></i>Vérifier réservations
                </a>
            </div>
        </div>
    </div>
</div>
@endsection