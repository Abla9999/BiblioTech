<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscription - BiblioTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-8 col-lg-6">
                <!-- Logo -->
                <div class="text-center mb-5">
                    <div class="bg-primary p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-book text-white fa-3x"></i>
                    </div>
                    <h1 class="h2 fw-bold text-primary">Biblio<span class="text-warning">Tech</span></h1>
                    <p class="text-muted">Rejoignez notre bibliothèque numérique</p>
                </div>

                <!-- Card d'inscription -->
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center fw-bold mb-4">Créer un compte</h2>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Name -->
                            <div class="mb-4">
                                <label for="name" class="form-label fw-semibold">
                                    <i class="fas fa-user me-2 text-primary"></i>Nom complet
                                </label>
                                <input id="name" type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                       placeholder="Jean Dupont">
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Adresse email
                                </label>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email"
                                       placeholder="votre@email.com">
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2 text-primary"></i>Mot de passe
                                </label>
                                <input id="password" type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="new-password"
                                       placeholder="••••••••">
                                @error('password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i> Minimum 8 caractères
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-2 text-primary"></i>Confirmer le mot de passe
                                </label>
                                <input id="password_confirmation" type="password" class="form-control form-control-lg" 
                                       name="password_confirmation" required autocomplete="new-password"
                                       placeholder="••••••••">
                            </div>

                            <!-- Champ rôle caché -->
                            <input type="hidden" name="role" value="user">

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold py-3">
                                    <i class="fas fa-user-plus me-2"></i>S'inscrire
                                </button>
                            </div>

                            <!-- Links -->
                            <div class="text-center">
                                <p class="text-muted mb-3">
                                    En vous inscrivant, vous acceptez nos 
                                    <a href="#" class="text-decoration-none">Conditions d'utilisation</a>
                                </p>
                                
                                <div class="mt-4">
                                    <p class="text-muted mb-0">Déjà un compte ?</p>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary mt-2">
                                        <i class="fas fa-sign-in-alt me-2"></i> Se connecter
                                    </a>
                                </div>
                                
                                <div class="mt-4">
                                    <a href="{{ route('home') }}" class="text-decoration-none">
                                        <i class="fas fa-arrow-left me-1"></i> Retour à l'accueil
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Avantages -->
                <div class="row mt-4 g-3">
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                <i class="fas fa-book text-primary"></i>
                            </div>
                            <p class="small mb-0">Accès illimité aux livres</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                <i class="fas fa-calendar-check text-success"></i>
                            </div>
                            <p class="small mb-0">Réservation simplifiée</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                <i class="fas fa-user-shield text-warning"></i>
                            </div>
                            <p class="small mb-0">Compte sécurisé</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
