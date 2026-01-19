@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Détails de la réservation</h1>
        <p class="text-muted mb-0">Informations complètes sur la réservation</p>
    </div>
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>
@endsection

@section('content')
<div class="card shadow">
    <!-- En-tête -->
    <div class="card-header 
        @if($reservation->statut == 'en_attente') bg-warning
        @elseif($reservation->statut == 'validee') bg-success
        @elseif($reservation->statut == 'annulee') bg-danger
        @else bg-secondary
        @endif text-white">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="h3 fw-bold mb-1">Réservation #{{ $reservation->id }}</h2>
                <p class="mb-0">
                    {{ $reservation->user->name }} • {{ $reservation->livre->titre }}
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <span class="badge bg-white 
                    @if($reservation->statut == 'en_attente') text-warning
                    @elseif($reservation->statut == 'validee') text-success
                    @elseif($reservation->statut == 'annulee') text-danger
                    @else text-secondary
                    @endif fs-6 px-3 py-2">
                    @if($reservation->statut == 'en_attente') En attente
                    @elseif($reservation->statut == 'validee') Validée
                    @elseif($reservation->statut == 'annulee') Annulée
                    @else Terminée
                    @endif
                </span>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <!-- Informations utilisateur -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">
                            <i class="fas fa-user me-2"></i>Informations utilisateur
                        </h5>
                        <div class="d-flex align-items-center mb-4">
                            <div class="{{ $reservation->user->role == 'admin' ? 'bg-purple' : 'bg-primary' }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                <i class="{{ $reservation->user->role == 'admin' ? 'text-purple' : 'text-primary' }} fas fa-user fs-3"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $reservation->user->name }}</h6>
                                <p class="text-muted mb-2">{{ $reservation->user->email }}</p>
                                <span class="badge {{ $reservation->user->role == 'admin' ? 'bg-purple' : 'bg-primary' }}">
                                    {{ $reservation->user->role == 'admin' ? 'Administrateur' : 'Utilisateur' }}
                                </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <p class="text-muted small mb-1">Date d'inscription</p>
                                <p class="fw-medium">{{ $reservation->user->created_at->format('d/m/Y') }}</p>
                            </div>
                            <div class="col-6">
                                <p class="text-muted small mb-1">Total réservations</p>
                                <p class="fw-medium">{{ $reservation->user->reservations()->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('admin.users.show', $reservation->user) }}" 
                               class="btn btn-sm btn-outline-primary">
                                Voir le profil complet →
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informations livre -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">
                            <i class="fas fa-book me-2"></i>Informations livre
                        </h5>
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-book text-success fs-3"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $reservation->livre->titre }}</h6>
                                <p class="text-muted mb-2">{{ $reservation->livre->auteur }}</p>
                                <span class="badge bg-primary">
                                    {{ $reservation->livre->categorie->nom }}
                                </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <p class="text-muted small mb-1">Disponibilité</p>
                                <p class="fw-medium {{ $reservation->livre->quantite_disponible > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $reservation->livre->quantite_disponible }}/{{ $reservation->livre->quantite_total }}
                                </p>
                            </div>
                            <div class="col-6">
                                <p class="text-muted small mb-1">Date de publication</p>
                                <p class="fw-medium">{{ $reservation->livre->date_publication->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('admin.livres.show', $reservation->livre) }}" 
                               class="btn btn-sm btn-outline-primary">
                                Voir les détails du livre →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détails réservation -->
        <div class="card bg-primary bg-opacity-10 border-primary mb-4">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">
                    <i class="fas fa-calendar me-2"></i>Détails de la réservation
                </h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small mb-1">Date de début</p>
                        <p class="h5 fw-bold">{{ $reservation->date_debut->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small mb-1">Date de fin</p>
                        <p class="h5 fw-bold">{{ $reservation->date_fin->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small mb-1">Durée</p>
                        <p class="h5 fw-bold">
                            {{ $reservation->date_debut->diffInDays($reservation->date_fin) }} jours
                        </p>
                    </div>
                    <div class="col-md-3 mb-3">
                        <p class="text-muted small mb-1">Date de création</p>
                        <p class="h5 fw-bold">{{ $reservation->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                
                @if($reservation->commentaire)
                    <div class="mt-4">
                        <p class="text-muted small mb-2">Commentaire de l'utilisateur</p>
                        <div class="bg-white rounded p-3 border">
                            <p class="mb-0">{{ $reservation->commentaire }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">Actions</h5>
                <div class="row g-3">
                    @if($reservation->statut == 'en_attente')
                        <div class="col-md-4">
                            <form action="{{ route('admin.reservations.valider', $reservation) }}" method="POST" class="h-100">
                                @csrf
                                <button type="submit" 
                                        class="btn btn-success w-100 h-100 py-3">
                                    <i class="fas fa-check me-2"></i>Valider la réservation
                                </button>
                            </form>
                        </div>
                    @endif
                    
                    @if($reservation->statut != 'annulee')
                        <div class="col-md-4">
                            <form action="{{ route('admin.reservations.annuler', $reservation) }}" method="POST" class="h-100">
                                @csrf
                                <button type="submit" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')"
                                        class="btn btn-danger w-100 h-100 py-3">
                                    <i class="fas fa-times me-2"></i>Annuler la réservation
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="col-md-4">
                        <form action="{{ route('admin.reservations.destroy', $reservation) }}" method="POST" class="h-100">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette réservation ? Cette action est irréversible.')"
                                    class="btn btn-dark w-100 h-100 py-3">
                                <i class="fas fa-trash me-2"></i>Supprimer définitivement
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection