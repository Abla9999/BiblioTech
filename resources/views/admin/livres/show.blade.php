@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Détails du livre</h1>
        <p class="text-muted mb-0">Informations complètes sur le livre</p>
    </div>
    <div>
        <a href="{{ route('admin.livres.edit', $livre) }}" class="btn btn-success me-2">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('admin.livres.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card shadow">
    <!-- En-tête -->
    <div class="card-header bg-primary text-white">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="h3 fw-bold mb-1">{{ $livre->titre }}</h2>
                <p class="mb-0">Par {{ $livre->auteur }}</p>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge bg-white text-primary fs-6 px-3 py-2">
                    {{ $livre->categorie->nom }}
                </span>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-lg-8">
                <!-- Informations principales -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Informations du livre</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Date de publication</p>
                                <p class="fw-bold">{{ $livre->date_publication->format('d/m/Y') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">ISBN</p>
                                <p class="fw-bold">{{ $livre->isbn ?? 'Non renseigné' }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Exemplaires totaux</p>
                                <p class="fw-bold">{{ $livre->quantite_total }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Exemplaires disponibles</p>
                                <p class="fw-bold {{ $livre->quantite_disponible > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $livre->quantite_disponible }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Description</h5>
                        @if($livre->description)
                            <p class="mb-0">{{ $livre->description }}</p>
                        @else
                            <p class="text-muted fst-italic">Aucune description disponible.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Statistiques -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Statistiques</h5>
                        
                        <!-- Disponibilité -->
                        <div class="mb-4">
                            <p class="text-muted small mb-2">Disponibilité</p>
                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ ($livre->quantite_disponible / $livre->quantite_total) * 100 }}%">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between small">
                                <span class="text-muted">{{ $livre->quantite_disponible }} dispo.</span>
                                <span class="text-muted">{{ $livre->quantite_total }} total</span>
                            </div>
                        </div>

                        <!-- Réservations -->
                        <div>
                            <p class="text-muted small mb-2">Réservations actives</p>
                            <p class="h2 fw-bold text-primary">
                                {{ $livre->reservations()->whereIn('statut', ['en_attente', 'validee'])->count() }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.livres.edit', $livre) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-edit me-2"></i>Modifier le livre
                            </a>
                            <form action="{{ route('admin.livres.destroy', $livre) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ? Cette action est irréversible.')"
                                        class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-2"></i>Supprimer le livre
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Réservations du livre -->
        <div class="mt-4">
            <h5 class="fw-bold mb-3">Réservations pour ce livre</h5>
            @php
                $reservations = $livre->reservations()->with('user')->latest()->take(5)->get();
            @endphp
            
            @if($reservations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Utilisateur</th>
                                <th>Dates</th>
                                <th>Statut</th>
                                <th>Date réservation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reservations as $reservation)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $reservation->user->name }}</div>
                                                <div class="text-muted small">{{ $reservation->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>{{ $reservation->date_debut->format('d/m/Y') }}</div>
                                        <div class="text-muted small">au {{ $reservation->date_fin->format('d/m/Y') }}</div>
                                    </td>
                                    <td>
                                        @if($reservation->statut == 'en_attente')
                                            <span class="badge bg-warning">En attente</span>
                                        @elseif($reservation->statut == 'validee')
                                            <span class="badge bg-success">Validée</span>
                                        @elseif($reservation->statut == 'annulee')
                                            <span class="badge bg-danger">Annulée</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">
                                        {{ $reservation->created_at->format('d/m/Y H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('admin.reservations.index') }}?livre={{ $livre->id }}" 
                       class="btn btn-link">
                        Voir toutes les réservations pour ce livre →
                    </a>
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-calendar-times fs-1 mb-3"></i>
                    <p>Aucune réservation pour ce livre.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection