@extends(auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.user')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold">Mon Profil</h1>
        <p class="text-muted mb-0">Gérez vos informations personnelles</p>
    </div>
    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" 
       class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4 mb-4">
        <!-- Carte utilisateur -->
        <div class="card shadow">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                    <i class="fas fa-user text-primary fa-3x"></i>
                </div>
                <h3 class="h5 fw-bold mb-1">{{ Auth::user()->name }}</h3>
                <p class="text-muted mb-2">{{ Auth::user()->email }}</p>
                <span class="badge bg-{{ Auth::user()->isAdmin() ? 'warning' : 'primary' }}">
                    <i class="fas fa-{{ Auth::user()->isAdmin() ? 'crown' : 'user' }} me-1"></i>
                    {{ Auth::user()->isAdmin() ? 'Administrateur' : 'Utilisateur' }}
                </span>
                
                <div class="mt-4">
                    <p class="text-muted small mb-1">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Inscrit le {{ Auth::user()->created_at->format('d/m/Y') }}
                    </p>
                    @if(Auth::user()->email_verified_at)
                        <p class="text-success small">
                            <i class="fas fa-check-circle me-1"></i>
                            Email vérifié
                        </p>
                    @else
                        <p class="text-warning small">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            Email non vérifié
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="card shadow mt-4">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">Mes statistiques</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Réservations totales
                        <span class="badge bg-primary">{{ Auth::user()->reservations()->count() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        En attente
                        <span class="badge bg-warning">{{ Auth::user()->reservations()->where('statut', 'en_attente')->count() }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        Validées
                        <span class="badge bg-success">{{ Auth::user()->reservations()->where('statut', 'validee')->count() }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Mettre à jour les informations -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-edit me-2"></i>Informations du profil
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <!-- Nom -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nom complet</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Adresse email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Bouton -->
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Changer le mot de passe -->
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-key me-2"></i>Changer le mot de passe
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <!-- Mot de passe actuel -->
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Mot de passe actuel</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                               id="current_password" name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nouveau mot de passe -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Nouveau mot de passe</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i> Minimum 8 caractères
                        </div>
                    </div>

                    <!-- Confirmation -->
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirmer le nouveau mot de passe</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <!-- Bouton -->
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-warning text-white">
                            <i class="fas fa-key me-2"></i>Changer le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Supprimer le compte -->
        <div class="card shadow border-danger mt-4">
            <div class="card-header bg-danger text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Zone de danger
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle me-2 text-danger"></i>
                    Une fois votre compte supprimé, toutes ses ressources et données seront définitivement effacées.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="fw-semibold mb-1">Supprimer définitivement mon compte</p>
                            <p class="text-muted small mb-0">Cette action est irréversible</p>
                        </div>
                        <button type="submit" class="btn btn-outline-danger" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">
                            <i class="fas fa-trash me-2"></i>Supprimer le compte
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection