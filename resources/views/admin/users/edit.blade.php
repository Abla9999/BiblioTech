@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Modifier l'utilisateur</h1>
        <p class="text-muted mb-0">Modifiez les informations de {{ $user->name }}</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">
                            Nom complet <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $user->name) }}"
                               required
                               class="form-control form-control-lg">
                        @error('name')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">
                            Adresse email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email', $user->email) }}"
                               required
                               class="form-control">
                        @error('email')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold d-block mb-3">
                            Rôle <span class="text-danger">*</span>
                        </label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check card border p-3 h-100">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="role" 
                                           value="user" 
                                           id="role_user"
                                           {{ old('role', $user->role) == 'user' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_user">
                                        <div class="fw-bold text-primary">Utilisateur</div>
                                        <div class="text-muted small">Accès au catalogue et réservations</div>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check card border p-3 h-100">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="role" 
                                           value="admin" 
                                           id="role_admin"
                                           {{ old('role', $user->role) == 'admin' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="role_admin">
                                        <div class="fw-bold text-purple">Administrateur</div>
                                        <div class="text-muted small">Accès complet à l'administration</div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @error('role')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">
                            Nouveau mot de passe (optionnel)
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-control"
                               placeholder="Laissez vide pour ne pas modifier">
                        @error('password')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Laissez ce champ vide si vous ne souhaitez pas modifier le mot de passe.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-bold">
                            Confirmer le nouveau mot de passe
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="form-control"
                               placeholder="Répétez le nouveau mot de passe">
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4">
                        <a href="{{ route('admin.users.index') }}" 
                           class="btn btn-secondary me-3">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Informations -->
        <div class="card mt-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-info-circle me-2"></i>Informations sur l'utilisateur
                </h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="text-muted small mb-1">Date d'inscription</p>
                        <p class="fw-medium">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted small mb-1">Dernière mise à jour</p>
                        <p class="fw-medium">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted small mb-1">Nombre de réservations</p>
                        <p class="fw-medium">{{ $user->reservations()->count() }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="text-muted small mb-1">Réservations actives</p>
                        <p class="fw-medium {{ $user->hasActiveReservation() ? 'text-success' : 'text-muted' }}">
                            {{ $user->reservations()->whereIn('statut', ['en_attente', 'validee'])->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection