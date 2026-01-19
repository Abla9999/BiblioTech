<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - BiblioTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-6 col-lg-5">
                <!-- Logo -->
                <div class="text-center mb-5">
                    <div class="bg-primary p-3 rounded-circle d-inline-block mb-3">
                        <i class="fas fa-book text-white fa-3x"></i>
                    </div>
                    <h1 class="h2 fw-bold text-primary">Biblio<span class="text-warning">Tech</span></h1>
                    <p class="text-muted">Bibliothèque numérique</p>
                </div>

                <!-- Card de connexion -->
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center fw-bold mb-4">Connexion</h2>

                        <!-- Session Status -->
                        @if (session('status'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('status') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope me-2 text-primary"></i>Adresse email
                                </label>
                                <input id="email" type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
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
                                       name="password" required autocomplete="current-password"
                                       placeholder="••••••••">
                                @error('password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4 form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    Se souvenir de moi
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold py-3">
                                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                                </button>
                            </div>

                            <!-- Links -->
                            <div class="text-center">
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-decoration-none">
                                        <i class="fas fa-key me-1"></i> Mot de passe oublié ?
                                    </a>
                                @endif
                                
                                <div class="mt-3">
                                    <p class="text-muted mb-0">Pas encore de compte ?</p>
                                    <a href="{{ route('register') }}" class="btn btn-outline-primary mt-2">
                                        <i class="fas fa-user-plus me-2"></i> Créer un compte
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

                <!-- Informations -->
                <div class="text-center mt-4">
                    <p class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Testez avec admin@bibliotheque.com / password123
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
