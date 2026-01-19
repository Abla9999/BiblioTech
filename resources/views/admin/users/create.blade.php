@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Ajouter un nouvel utilisateur</h1>
        <p class="text-muted mb-0">Créez un nouveau compte utilisateur ou administrateur</p>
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
                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">
                            Nom complet <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               required
                               class="form-control form-control-lg"
                               placeholder="Ex: Jean Dupont">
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
                               value="{{ old('email') }}"
                               required
                               class="form-control"
                               placeholder="Ex: jean.dupont@email.com">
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
                                           {{ old('role', 'user') == 'user' ? 'checked' : '' }}>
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
                                           {{ old('role') == 'admin' ? 'checked' : '' }}>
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
                            Mot de passe <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required
                               class="form-control"
                               placeholder="Minimum 8 caractères">
                        @error('password')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-bold">
                            Confirmer le mot de passe <span class="text-danger">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required
                               class="form-control"
                               placeholder="Répétez le mot de passe">
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4">
                        <a href="{{ route('admin.users.index') }}" 
                           class="btn btn-secondary me-3">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i> Créer l'utilisateur
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Conseils -->
        <div class="card border-primary mt-4">
            <div class="card-body">
                <h6 class="fw-bold text-primary mb-3">
                    <i class="fas fa-lightbulb me-2"></i>Conseils pour créer un utilisateur
                </h6>
                <ul class="mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Pour un administrateur, choisissez un mot de passe fort et sécurisé
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Assurez-vous que l'email n'est pas déjà utilisé par un autre compte
                    </li>
                    <li>
                        <i class="fas fa-check text-success me-2"></i>
                        Informez l'utilisateur de ses identifiants après création
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection