<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque en Ligne - Accueil</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-purple {
            background-color: #6f42c1 !important;
        }
        .text-purple {
            color: #6f42c1 !important;
        }
        .border-purple {
            border-color: #6f42c1 !important;
        }
        .btn-purple {
            background-color: #6f42c1;
            border-color: #6f42c1;
            color: white;
        }
        .btn-purple:hover {
            background-color: #5a32a3;
            border-color: #5a32a3;
            color: white;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .nav-gradient {
            background: linear-gradient(90deg, #1e3a8a 0%, #1e40af 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        footer {
            background: linear-gradient(90deg, #111827 0%, #1f2937 100%);
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .bg-purple-light {
            background-color: rgba(111, 66, 193, 0.1) !important;
        }
        .text-purple-light {
            color: rgba(111, 66, 193, 0.8) !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark nav-gradient py-3">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <div class="bg-white p-2 rounded me-3">
                    <i class="fas fa-book text-purple fs-4"></i>
                </div>
                <div>
                    <h1 class="h3 fw-bold mb-0 text-white">Biblio<span class="text-warning">Tech</span></h1>
                    <p class="small text-light mb-0">Bibliothèque numérique</p>
                </div>
            </a>

            <!-- Boutons de connexion -->
            <div class="d-flex">
                <a href="{{ route('login') }}" class="btn btn-light text-purple fw-bold me-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Connexion
                </a>
                <a href="{{ route('register') }}" class="btn btn-warning text-dark fw-bold">
                    <i class="fas fa-user-plus me-2"></i>Inscription
                </a>
            </div>
        </div>
    </nav>

    <!-- Section Hero -->
    <section class="hero-gradient text-white py-5">
        <div class="container py-5">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">
                        Bienvenue dans votre<br>
                        <span class="text-warning">Bibliothèque Numérique</span>
                    </h1>
                    <p class="lead mb-5 opacity-90">
                        Découvrez, explorez et réservez des milliers de livres en ligne.
                        Gestion simplifiée pour les lecteurs passionnés.
                    </p>
                    <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                        <a href="{{ route('register') }}" 
                           class="btn btn-light btn-lg text-purple fw-bold px-5 py-3">
                            <i class="fas fa-rocket me-2"></i>Commencer gratuitement
                        </a>
                        <a href="#features" 
                           class="btn btn-outline-light btn-lg fw-bold px-5 py-3">
                            <i class="fas fa-play-circle me-2"></i>Découvrir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow text-center p-4 h-100 stat-card">
                        <div class="display-4 fw-bold text-purple mb-3">{{ $stats['total_livres'] }}+</div>
                        <h3 class="h5 fw-bold text-dark mb-2">Total de livres</h3>
                        <p class="text-muted mb-0">Large collection de livres variés</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow text-center p-4 h-100 stat-card">
                        <div class="display-4 fw-bold text-success mb-3">{{ $stats['livres_disponibles'] }}+</div>
                        <h3 class="h5 fw-bold text-dark mb-2">Livres disponibles</h3>
                        <p class="text-muted mb-0">Prêts à être réservés</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow text-center p-4 h-100 stat-card">
                        <div class="display-4 fw-bold text-info mb-3">{{ $stats['total_categories'] }}+</div>
                        <h3 class="h5 fw-bold text-dark mb-2">Catégories</h3>
                        <p class="text-muted mb-0">Romans, Science-fiction, Histoire...</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center display-5 fw-bold text-dark mb-4">Pourquoi choisir BiblioTech ?</h2>
            <p class="text-center lead text-muted mb-5">
                Une plateforme moderne et intuitive pour gérer votre expérience de lecture
            </p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow h-100 card-hover">
                        <div class="card-body p-4">
                            <div class="bg-purple-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 64px; height: 64px;">
                                <i class="fas fa-search text-purple fs-3"></i>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Recherche avancée</h3>
                            <p class="text-muted mb-0">Trouvez rapidement des livres par titre, auteur ou catégorie avec notre moteur de recherche puissant.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 shadow h-100 card-hover">
                        <div class="card-body p-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 64px; height: 64px;">
                                <i class="fas fa-bookmark text-success fs-3"></i>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Réservation simple</h3>
                            <p class="text-muted mb-0">Réservez vos livres en quelques clics. Suivez l'état de vos réservations en temps réel.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card border-0 shadow h-100 card-hover">
                        <div class="card-body p-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 64px; height: 64px;">
                                <i class="fas fa-user-shield text-info fs-3"></i>
                            </div>
                            <h3 class="h4 fw-bold text-dark mb-3">Gestion sécurisée</h3>
                            <p class="text-muted mb-0">Système de rôles avancé avec séparation admin/utilisateur pour une gestion optimale.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-12">
                    <div class="d-flex justify-content-center align-items-center mb-4">
                        <div class="bg-white p-2 rounded me-3">
                            <i class="fas fa-book text-purple fs-3"></i>
                        </div>
                        <h2 class="h2 fw-bold mb-0 text-white">Biblio<span class="text-warning">Tech</span></h2>
                    </div>
                    <p class="text-muted mb-4">
                        Plateforme de gestion de bibliothèque développée avec Laravel. 
                        Projet académique démontrant les meilleures pratiques de développement web.
                    </p>
                    <div class="d-flex justify-content-center gap-4 mb-4">
                        <a href="#" class="text-muted text-decoration-none fs-4">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-muted text-decoration-none fs-4">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-muted text-decoration-none fs-4">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="text-muted text-decoration-none fs-4">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                    <p class="text-muted small mb-0">
                        © {{ date('Y') }} BiblioTech. Projet Laravel - Tous droits réservés.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>