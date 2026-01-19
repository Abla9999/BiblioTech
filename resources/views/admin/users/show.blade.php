@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Détails de l'utilisateur</h1>
        <p class="text-muted mb-0">Informations complètes sur le compte</p>
    </div>
    <div>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-success me-2">
            <i class="fas fa-edit me-2"></i>Modifier
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card shadow">
    <!-- En-tête -->
    <div class="card-header {{ $user->role == 'admin' ? 'bg-purple' : 'bg-primary' }} text-white">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 60px; height: 60px; background: rgba(255,255,255,0.2);">
                        <i class="fas fa-user fs-3"></i>
                    </div>
                    <div>
                        <h2 class="h3 fw-bold mb-1">{{ $user->name }}</h2>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                @if($user->role == 'admin')
                    <span class="badge bg-white text-purple fs-6 px-3 py-2">
                        <i class="fas fa-crown me-2"></i> Administrateur
                    </span>
                @else
                    <span class="badge bg-white text-primary fs-6 px-3 py-2">
                        <i class="fas fa-user me-2"></i> Utilisateur
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-lg-8">
                <!-- Informations principales -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Informations du compte</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Date d'inscription</p>
                                <p class="fw-bold">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Dernière connexion</p>
                                <p class="fw-bold">
    {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y à H:i') : 'Jamais connecté' }}
</p>

                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Email vérifié</p>
                                <p class="fw-bold {{ $user->email_verified_at ? 'text-success' : 'text-danger' }}">
                                    {{ $user->email_verified_at ? 'Oui' : 'Non' }}
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Statut du compte</p>
                                <p class="fw-bold text-success">Actif</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="card bg-primary bg-opacity-10 border-primary mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Statistiques</h5>
                        <div class="row text-center">
                            <div class="col-md-4 mb-3">
                                <div class="display-6 fw-bold text-primary mb-2">
                                    {{ $user->reservations()->count() }}
                                </div>
                                <p class="text-muted small mb-0">Total réservations</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="display-6 fw-bold text-success mb-2">
                                    {{ $user->reservations()->whereIn('statut', ['en_attente', 'validee'])->count() }}
                                </div>
                                <p class="text-muted small mb-0">Réservations actives</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="display-6 fw-bold text-info mb-2">
                                    {{ $user->reservations()->where('statut', 'validee')->count() }}
                                </div>
                                <p class="text-muted small mb-0">Réservations validées</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Actions rapides -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Actions</h5>
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" 
                               class="btn btn-primary">
                                <i class="fas fa-edit me-2"></i>Modifier l'utilisateur
                            </a>
                            @if($user->id !== Auth::id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')"
                                            class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Supprimer l'utilisateur
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary" disabled>
                                    <i class="fas fa-exclamation-circle me-2"></i>Vous ne pouvez pas vous supprimer
                                </button>
                            @endif
                            <a href="mailto:{{ $user->email }}" 
                               class="btn btn-success">
                                <i class="fas fa-envelope me-2"></i>Envoyer un email
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Rôle -->
                <div class="card {{ $user->role == 'admin' ? 'bg-purple bg-opacity-10 border-purple' : 'bg-primary bg-opacity-10 border-primary' }}">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Permissions</h5>
                        <ul class="list-unstyled mb-0">
                            @if($user->role == 'admin')
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>Accès complet à l'administration</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>Gestion des livres</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>Gestion des utilisateurs</span>
                                </li>
                                <li>
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>Validation des réservations</span>
                                </li>
                            @else
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>Consulter le catalogue</span>
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <span>Réserver des livres</span>
                                </li>
                                <li>
                                    <i class="fas fa-times text-danger me-2"></i>
                                    <span>Accès à l'administration</span>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Réservations de l'utilisateur -->
        <div class="mt-4">
            <h5 class="fw-bold mb-3">Réservations de {{ $user->name }}</h5>
            @php
                $reservations = $user->reservations()->with('livre')->latest()->take(5)->get();
            @endphp
            
            @if($reservations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Livre</th>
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
                    <a href="{{ route('admin.reservations.index') }}?user={{ $user->id }}" 
                       class="btn btn-link">
                        Voir toutes les réservations de cet utilisateur →
                    </a>
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-calendar-times fs-1 mb-3"></i>
                    <p>Cet utilisateur n'a aucune réservation.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection