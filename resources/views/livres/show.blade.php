@extends('layouts.user')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-body">
                <!-- Titre et auteur -->
                <h1 class="h2 fw-bold mb-3">{{ $livre->titre }}</h1>
                <div class="d-flex align-items-center mb-4">
                    <span class="badge bg-primary me-3">{{ $livre->categorie->nom }}</span>
                    <span class="text-muted">
                        <i class="fas fa-user me-1"></i>{{ $livre->auteur }}
                    </span>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3">Description</h5>
                    <div class="card border">
                        <div class="card-body">
                            @if($livre->description)
                                <p class="mb-0">{{ $livre->description }}</p>
                            @else
                                <p class="text-muted fst-italic mb-0">Aucune description disponible.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Informations -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-calendar me-2"></i>Date de publication
                                </h6>
                                <p class="mb-0">{{ $livre->date_publication->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-barcode me-2"></i>ISBN
                                </h6>
                                <p class="mb-0">{{ $livre->isbn ?? 'Non disponible' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Disponibilité -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Disponibilité</h5>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Exemplaires disponibles:</span>
                        <span class="h5 fw-bold {{ $livre->quantite_disponible > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $livre->quantite_disponible }}/{{ $livre->quantite_total }}
                        </span>
                    </div>
                    
                    <!-- Barre de progression -->
                    <div class="progress mb-3" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ ($livre->quantite_disponible / $livre->quantite_total) * 100 }}%">
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-grid gap-3">
                    @if($livre->quantite_disponible > 0 && !$hasActiveReservation)
                        <a href="{{ route('reservations.create', $livre) }}" 
                           class="btn btn-primary btn-lg">
                            <i class="fas fa-bookmark me-2"></i>Réserver ce livre
                        </a>
                    @elseif($hasActiveReservation)
                        <button class="btn btn-secondary btn-lg" disabled>
                            <i class="fas fa-exclamation-circle me-2"></i>Vous avez déjà une réservation active
                        </button>
                        <a href="{{ route('reservations.index') }}" 
                           class="btn btn-warning">
                            <i class="fas fa-eye me-2"></i>Voir ma réservation
                        </a>
                    @else
                        <button class="btn btn-danger btn-lg" disabled>
                            <i class="fas fa-times-circle me-2"></i>Indisponible pour le moment
                        </button>
                    @endif

                    <a href="{{ route('livres.index') }}" 
                       class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour au catalogue
                    </a>
                </div>
            </div>
        </div>

        <!-- Informations importantes -->
        <div class="card border-primary">
            <div class="card-body">
                <h6 class="fw-bold text-primary mb-3">
                    <i class="fas fa-info-circle me-2"></i>Informations importantes
                </h6>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Une réservation à la fois par utilisateur
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Durée maximum: 14 jours
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Validation par l'administrateur requise
                    </li>
                    <li>
                        <i class="fas fa-check text-success me-2"></i>
                        Annulation possible avant validation
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Livres similaires -->
@if(isset($livresSimilaires) && $livresSimilaires->count() > 0)
<div class="mt-5">
    <h4 class="fw-bold mb-4">Livres similaires</h4>
    <div class="row">
        @foreach($livresSimilaires as $livreSimilaire)
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2">{{ $livreSimilaire->titre }}</h6>
                        <p class="text-muted small mb-3">{{ $livreSimilaire->auteur }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge {{ $livreSimilaire->quantite_disponible > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $livreSimilaire->quantite_disponible }} dispo.
                            </span>
                            <a href="{{ route('livres.show', $livreSimilaire) }}" class="btn btn-sm btn-outline-primary">
                                Voir →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection