@extends('layouts.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <!-- En-tête -->
            <div class="card-header 
                @if($reservation->statut == 'en_attente') bg-warning text-white
                @elseif($reservation->statut == 'validee') bg-success text-white
                @elseif($reservation->statut == 'annulee') bg-danger text-white
                @else bg-secondary text-white
                @endif">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1">Réservation #{{ $reservation->id }}</h5>
                        <p class="mb-0 opacity-90">{{ $reservation->livre->titre }}</p>
                    </div>
                    <div>
                        @if($reservation->statut == 'en_attente')
                            <span class="badge bg-white text-warning fs-6 px-3 py-2">
                                <i class="fas fa-clock me-1"></i> En attente
                            </span>
                        @elseif($reservation->statut == 'validee')
                            <span class="badge bg-white text-success fs-6 px-3 py-2">
                                <i class="fas fa-check me-1"></i> Validée
                            </span>
                        @elseif($reservation->statut == 'annulee')
                            <span class="badge bg-white text-danger fs-6 px-3 py-2">
                                <i class="fas fa-times me-1"></i> Annulée
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Informations livre -->
                        <div class="card border mb-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-book me-2"></i>Informations du livre
                                </h6>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-book text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $reservation->livre->titre }}</div>
                                        <div class="text-muted small">{{ $reservation->livre->auteur }}</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <p class="text-muted small mb-1">Catégorie</p>
                                        <p class="fw-medium">{{ $reservation->livre->categorie->nom }}</p>
                                    </div>
                                    <div class="col-6">
                                        <p class="text-muted small mb-1">ISBN</p>
                                        <p class="fw-medium">{{ $reservation->livre->isbn ?? 'Non disponible' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Dates -->
                        <div class="card border mb-4">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">
                                    <i class="fas fa-calendar me-2"></i>Dates de réservation
                                </h6>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="display-6 fw-bold text-primary mb-2">
                                            {{ $reservation->date_debut->format('d') }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $reservation->date_debut->format('M Y') }}
                                        </div>
                                        <p class="mt-2 mb-0">Date de début</p>
                                    </div>
                                    <div class="col-6">
                                        <div class="display-6 fw-bold text-success mb-2">
                                            {{ $reservation->date_fin->format('d') }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ $reservation->date_fin->format('M Y') }}
                                        </div>
                                        <p class="mt-2 mb-0">Date de fin</p>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <p class="mb-0">
                                        Durée: {{ $reservation->date_debut->diffInDays($reservation->date_fin) }} jours
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Commentaire -->
                @if($reservation->commentaire)
                    <div class="card border mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-comment me-2"></i>Votre commentaire
                            </h6>
                            <p class="mb-0">{{ $reservation->commentaire }}</p>
                        </div>
                    </div>
                @endif

                <!-- Informations supplémentaires -->
                <div class="card border">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-2"></i>Informations supplémentaires
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Date de création</p>
                                <p class="fw-medium">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Dernière mise à jour</p>
                                <p class="fw-medium">{{ $reservation->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="d-flex justify-content-between border-top pt-4 mt-4">
                    <a href="{{ route('reservations.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Retour à mes réservations
                    </a>
                    
                    @if(in_array($reservation->statut, ['en_attente', 'validee']))
                        <form action="{{ route('reservations.destroy', $reservation) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')"
                                    class="btn btn-danger">
                                <i class="fas fa-times me-2"></i>Annuler la réservation
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection