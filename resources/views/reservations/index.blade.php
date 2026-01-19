@extends('layouts.user')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 fw-bold mb-2">Mes Réservations</h1>
        <p class="text-muted mb-0">Historique et suivi de vos réservations</p>
    </div>
    <a href="{{ route('livres.index') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Nouvelle réservation
    </a>
</div>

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

@if($reservations->isEmpty())
    <div class="card shadow text-center py-5">
        <div class="card-body">
            <i class="fas fa-calendar-times text-muted fs-1 mb-3"></i>
            <h5 class="fw-bold mb-3">Vous n'avez aucune réservation</h5>
            <p class="text-muted mb-4">Commencez par explorer notre catalogue de livres !</p>
            <a href="{{ route('livres.index') }}" class="btn btn-primary">
                <i class="fas fa-book me-2"></i>Explorer les livres
            </a>
        </div>
    </div>
@else
    <!-- Table des réservations -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Livre</th>
                            <th>Dates</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservations as $reservation)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-book text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $reservation->livre->titre }}</div>
                                            <div class="text-muted small">{{ $reservation->livre->auteur }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $reservation->date_debut->format('d/m/Y') }}</div>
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
                                    @elseif($reservation->statut == 'annulee')
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i> Annulée
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('reservations.show', $reservation) }}" 
                                           class="btn btn-outline-primary" title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if(in_array($reservation->statut, ['en_attente', 'validee']))
                                            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')"
                                                        class="btn btn-outline-danger" title="Annuler">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($reservations->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $reservations->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary bg-opacity-10 border-primary">
                <div class="card-body text-center">
                    <div class="h2 fw-bold text-primary mb-2">{{ $reservations->total() }}</div>
                    <p class="text-muted small mb-0">Total réservations</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning bg-opacity-10 border-warning">
                <div class="card-body text-center">
                    @php
                        $enAttente = $reservations->where('statut', 'en_attente')->count();
                    @endphp
                    <div class="h2 fw-bold text-warning mb-2">{{ $enAttente }}</div>
                    <p class="text-muted small mb-0">En attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success bg-opacity-10 border-success">
                <div class="card-body text-center">
                    @php
                        $validees = $reservations->where('statut', 'validee')->count();
                    @endphp
                    <div class="h2 fw-bold text-success mb-2">{{ $validees }}</div>
                    <p class="text-muted small mb-0">Validées</p>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection