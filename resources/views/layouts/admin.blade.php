<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - BiblioTech</title>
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
        .sidebar-gradient {
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
            min-height: 100vh;
        }
        .admin-header {
            background: linear-gradient(90deg, #111827 0%, #1f2937 100%);
        }
        .active-menu {
            background: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #fbbf24;
        }
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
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
<body class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar-gradient text-white d-none d-md-block" style="width: 250px;">
        <!-- Logo -->
        <div class="p-4 border-bottom border-primary">
            <div class="d-flex align-items-center">
                <div class="bg-white p-2 rounded me-3">
                    <i class="fas fa-crown text-purple"></i>
                </div>
                <div>
                    <h1 class="h5 fw-bold mb-0">Admin Panel</h1>
                    <p class="small text-light mb-0">BiblioTech</p>
                </div>
            </div>
        </div>

        <!-- Menu Principal -->
        <div class="p-3">
            <div class="mb-4">
                <h6 class="text-uppercase text-light opacity-75 small fw-bold mb-3 px-3">PRINCIPAL</h6>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-tachometer-alt me-3"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mb-4">
                <h6 class="text-uppercase text-light opacity-75 small fw-bold mb-3 px-3">GESTION</h6>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.livres.index') }}" 
                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.livres.*') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-book me-3"></i>
                            <span>Livres</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" 
                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.users.*') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-users me-3"></i>
                            <span>Utilisateurs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.reservations.index') }}" 
                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.reservations.*') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-calendar-check me-3"></i>
                            <span>Réservations</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mb-4">
                <h6 class="text-uppercase text-light opacity-75 small fw-bold mb-3 px-3">OUTILS AVANCÉS</h6>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.statistiques') }}" 
                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.statistiques') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-chart-bar me-3"></i>
                            <span>Statistiques</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.export') }}"

                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.export') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-file-export me-3"></i>
                            <span>Export</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.notifications') }}"

                           class="nav-link text-white d-flex align-items-center {{ request()->routeIs('admin.notifications') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-bell me-3"></i>
                            <span>Notifications</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mb-4">
                <h6 class="text-uppercase text-light opacity-75 small fw-bold mb-3 px-3">COMPTE</h6>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" 
                           class="nav-link text-white d-flex align-items-center">
                            <i class="fas fa-user-cog me-3"></i>
                            <span>Mon Profil</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="w-100">
                            @csrf
                            <button type="submit" 
                                    class="nav-link text-white d-flex align-items-center w-100 bg-transparent border-0 text-start">
                                <i class="fas fa-sign-out-alt me-3"></i>
                                <span>Déconnexion</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Statut Admin -->
            <div class="mt-auto p-3 bg-purple-light rounded">
                <div class="d-flex align-items-center">
                    <div class="bg-purple rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i class="fas fa-user-shield text-white"></i>
                    </div>
                    <div>
                        <p class="fw-bold mb-0">{{ Auth::user()->name }}</p>
                        <p class="small text-purple mb-0">Administrateur</p>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-grow-1 d-flex flex-column">
        <!-- Top Header -->
        <header class="admin-header text-white">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center py-3 px-4">
                    <!-- Mobile menu button -->
                    <button class="btn btn-dark d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="d-none d-md-block">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" class="text-light text-decoration-none">
                                    <i class="fas fa-home"></i>
                                </a>
                            </li>
                            <li class="breadcrumb-item text-light">Admin</li>
                            @if(!request()->routeIs('admin.dashboard'))
                                <li class="breadcrumb-item active text-white">
                                    @if(request()->routeIs('admin.livres.*')) Livres
                                    @elseif(request()->routeIs('admin.users.*')) Utilisateurs
                                    @elseif(request()->routeIs('admin.reservations.*')) Réservations
                                    @elseif(request()->routeIs('admin.statistiques')) Statistiques
                                    @elseif(request()->routeIs('admin.export')) Export
                                    @elseif(request()->routeIs('admin.notifications')) Notifications
                                    @endif
                                </li>
                            @endif
                        </ol>
                    </nav>

                    <!-- User Menu -->
                    <div class="d-flex align-items-center">
                        <!-- Notifications -->
                        <button class="btn btn-dark position-relative me-3">
                            <i class="fas fa-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                <span class="visually-hidden">Notifications</span>
                            </span>
                        </button>

                        <!-- Admin Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-purple dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                    <i class="fas fa-user-shield text-purple"></i>
                                </div>
                                <div class="text-start d-none d-md-block">
                                    <p class="fw-bold mb-0">{{ Auth::user()->name }}</p>
                                    <p class="small text-light mb-0">Administrateur</p>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-cog me-2"></i>Mon Profil
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Sidebar -->
        <div class="offcanvas offcanvas-start d-md-none sidebar-gradient text-white" tabindex="-1" id="mobileSidebar">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu Admin</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.livres.index') }}" class="nav-link text-white {{ request()->routeIs('admin.livres.*') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-book me-2"></i>Livres
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link text-white {{ request()->routeIs('admin.users.*') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-users me-2"></i>Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.reservations.index') }}" class="nav-link text-white {{ request()->routeIs('admin.reservations.*') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-calendar-check me-2"></i>Réservations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.statistiques') }}" class="nav-link text-white {{ request()->routeIs('admin.statistiques') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-chart-bar me-2"></i>Statistiques
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.export') }}" class="nav-link text-white {{ request()->routeIs('admin.export') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-file-export me-2"></i>Export
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.notifications') }}" class="nav-link text-white {{ request()->routeIs('admin.notifications') ? 'active bg-purple' : '' }}">
                            <i class="fas fa-bell me-2"></i>Notifications
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" class="nav-link text-white">
                            <i class="fas fa-user-cog me-2"></i>Mon Profil
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Page Content -->
        <main class="flex-grow-1 p-3 p-md-4">
            <div class="container-fluid">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Page Header -->
                <div class="mb-4">
                    @yield('header')
                </div>

                <!-- Main Content -->
                <div class="card shadow">
                    <div class="card-body">
                        @yield('content')
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>