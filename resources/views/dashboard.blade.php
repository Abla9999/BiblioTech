@extends('layouts.user')

@section('content')
<div class="mb-4">
    <h1 class="h2 fw-bold mb-2">Bonjour, {{ Auth::user()->name }} !</h1>
    <p class="text-muted">Bienvenue sur votre tableau de bord personnel.</p>
</div>

<!-- Réservation active -->
@php
    $reservationActive = Auth::user()->activeReservation();
@endphp

@if($reservationActive)
<div class="card bg-primary text-white shadow-lg mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="card-title fw-bold mb-2">📖 Votre réservation active</h5>
                <p class="mb-1">{{ $reservationActive->livre->titre }}</p>
                <p class="small opacity-90 mb-3">Par {{ $reservationActive->livre->auteur }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-white text-primary px-3 py-2">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $reservationActive->date_debut->format('d/m/Y') }} - {{ $reservationActive->date_fin->format('d/m/Y') }}
                    </span>
                    <span class="badge bg-warning text-dark px-3 py-2">
                        @if($reservationActive->statut == 'en_attente')
                            <i class="fas fa-clock me-1"></i> En attente
                        @else
                            <i class="fas fa-check me-1"></i> Validée
                        @endif
                    </span>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                @if($reservationActive->statut == 'en_attente')
                <form action="{{ route('reservations.destroy', $reservationActive) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')"
                            class="btn btn-light text-danger fw-bold px-4 py-2">
                        <i class="fas fa-times me-2"></i>Annuler
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <a href="{{ route('livres.index') }}" class="card text-decoration-none hover-shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-book text-primary fs-3"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Explorer les livres</h6>
                    <p class="text-muted small mb-0">Parcourir le catalogue</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('reservations.index') }}" class="card text-decoration-none hover-shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-calendar-check text-success fs-3"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Mes réservations</h6>
                    <p class="text-muted small mb-0">Historique et suivi</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('profile.edit') }}" class="card text-decoration-none hover-shadow h-100">
            <div class="card-body d-flex align-items-center">
                <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-user-cog text-info fs-3"></i>
                </div>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Mon profil</h6>
                    <p class="text-muted small mb-0">Modifier mes informations</p>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Livres récents -->
<div class="card shadow">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="card-title fw-bold mb-0">Livres récemment ajoutés</h5>
            <a href="{{ route('livres.index') }}" class="btn btn-link text-decoration-none">
                Voir tout <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @php
                $livresRecents = \App\Models\Livre::where('quantite_disponible', '>', 0)
                    ->latest()
                    ->take(3)
                    ->get();
            @endphp
            
            @forelse($livresRecents as $livre)
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary">{{ $livre->categorie->nom }}</span>
                            <span class="badge bg-success">{{ $livre->quantite_disponible }} dispo.</span>
                        </div>
                        <h6 class="fw-bold">{{ $livre->titre }}</h6>
                        <p class="text-muted small mb-3">{{ $livre->auteur }}</p>
                        <p class="text-muted small mb-4">{{ Str::limit($livre->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">{{ $livre->date_publication->format('d/m/Y') }}</span>
                            @if(!Auth::user()->hasActiveReservation())
                                <a href="{{ route('reservations.create', $livre) }}" 
                                   class="btn btn-primary btn-sm">
                                    Réserver
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4 text-muted">
                <i class="fas fa-book-open fs-1 mb-3"></i>
                <p>Aucun livre disponible pour le moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection