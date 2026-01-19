@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Gestion des Réservations</h1>
        <p class="text-muted mb-0">Validez, annulez ou supprimez les réservations</p>
    </div>
</div>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filtres -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reservations.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-control">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="validee" {{ request('statut') == 'validee' ? 'selected' : '' }}>Validées</option>
                    <option value="annulee" {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulées</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Utilisateur</label>
                <select name="user_id" class="form-control">
                    <option value="">Tous les utilisateurs</option>
                    @foreach(\App\Models\User::all() as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Livre</label>
                <select name="livre_id" class="form-control">
                    <option value="">Tous les livres</option>
                    @foreach(\App\Models\Livre::all() as $l)
                        <option value="{{ $l->id }}" {{ request('livre_id') == $l->id ? 'selected' : '' }}>{{ $l->titre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Boutons de filtres rapides -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.reservations.index') }}" 
       class="btn {{ !request()->has('statut') ? 'btn-primary' : 'btn-outline-primary' }}">
        Toutes
    </a>
    <a href="{{ route('admin.reservations.index', ['statut' => 'en_attente']) }}" 
       class="btn {{ request('statut') == 'en_attente' ? 'btn-warning' : 'btn-outline-warning' }}">
        <i class="fas fa-clock me-2"></i>En attente
    </a>
    <a href="{{ route('admin.reservations.index', ['statut' => 'validee']) }}" 
       class="btn {{ request('statut') == 'validee' ? 'btn-success' : 'btn-outline-success' }}">
        <i class="fas fa-check me-2"></i>Validées
    </a>
    <a href="{{ route('admin.reservations.index', ['statut' => 'annulee']) }}" 
       class="btn {{ request('statut') == 'annulee' ? 'btn-danger' : 'btn-outline-danger' }}">
        <i class="fas fa-times me-2"></i>Annulées
    </a>
</div>

<!-- Table des réservations -->
<div class="card shadow">
    <div class="card-body">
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
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="{{ $reservation->user->role == 'admin' ? 'bg-purple' : 'bg-primary' }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user {{ $reservation->user->role == 'admin' ? 'text-purple' : 'text-primary' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $reservation->user->name }}</div>
                                        <div class="text-muted small">{{ $reservation->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-book text-success"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $reservation->livre->titre }}</div>
                                        <div class="text-muted small">{{ $reservation->livre->auteur }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $reservation->date_debut->format('d/m/Y') }}</div>
                                <div class="text-muted small">
                                    au {{ $reservation->date_fin->format('d/m/Y') }}
                                </div>
                                <div class="text-muted smaller">
                                    {{ $reservation->created_at->format('H:i') }}
                                </div>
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
                                @elseif($reservation->statut == 'annulee')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i> Annulée
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                       class="btn btn-outline-primary" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($reservation->statut == 'en_attente')
                                        <form action="{{ route('admin.reservations.valider', $reservation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-outline-success" title="Valider la réservation">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if($reservation->statut != 'annulee')
                                        <form action="{{ route('admin.reservations.annuler', $reservation) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')"
                                                    class="btn btn-outline-danger" title="Annuler la réservation">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette réservation ?')"
                                                class="btn btn-outline-dark" title="Supprimer définitivement">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-calendar-times fs-1 mb-3"></i>
                                <p class="h5">Aucune réservation trouvée</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($reservations->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $reservations->links('pagination::bootstrap-5') }}

            </div>
        @endif
    </div>
</div>

<!-- Statistiques -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary bg-opacity-10 border-primary border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-primary small fw-bold mb-1">Total réservations</p>
                        <h2 class="fw-bold text-primary">{{ $reservations->total() }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-calendar-alt text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning bg-opacity-10 border-warning border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-warning small fw-bold mb-1">En attente</p>
                        <h2 class="fw-bold text-warning">
                            {{ \App\Models\Reservation::where('statut', 'en_attente')->count() }}
                        </h2>
                    </div>
                    <div class="bg-warning bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-clock text-warning fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success bg-opacity-10 border-success border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-success small fw-bold mb-1">Validées</p>
                        <h2 class="fw-bold text-success">
                            {{ \App\Models\Reservation::where('statut', 'validee')->count() }}
                        </h2>
                    </div>
                    <div class="bg-success bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-check-circle text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger bg-opacity-10 border-danger border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-danger small fw-bold mb-1">Annulées</p>
                        <h2 class="fw-bold text-danger">
                            {{ \App\Models\Reservation::where('statut', 'annulee')->count() }}
                        </h2>
                    </div>
                    <div class="bg-danger bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-times-circle text-danger fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection