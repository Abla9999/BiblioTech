@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Statistiques avancées</h1>
        <p class="text-muted mb-0">Analyses et tendances de votre bibliothèque</p>
    </div>
    <div class="btn-group">
        <button class="btn btn-outline-primary" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Imprimer
        </button>
        <a href="{{ route('admin.export') }}" class="btn btn-primary">
            <i class="fas fa-download me-2"></i>Exporter
        </a>
    </div>
</div>
@endsection

@section('content')
<!-- Cartes de statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Livres</h6>
                        <h2 class="fw-bold">{{ $stats['total_livres'] }}</h2>
                    </div>
                    <i class="fas fa-book fa-2x opacity-50"></i>
                </div>
                <p class="mb-0">{{ $stats['livres_disponibles'] }} disponibles</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Utilisateurs</h6>
                        <h2 class="fw-bold">{{ $stats['total_utilisateurs'] }}</h2>
                    </div>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
                <p class="mb-0">{{ $stats['utilisateurs_actifs'] }} actifs</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Réservations</h6>
                        <h2 class="fw-bold">{{ $stats['total_reservations'] }}</h2>
                    </div>
                    <i class="fas fa-calendar-check fa-2x opacity-50"></i>
                </div>
                <p class="mb-0">{{ $stats['reservations_en_attente'] }} en attente</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Taux d'occupation</h6>
                        <h2 class="fw-bold">
                            @php
                                $taux = $stats['total_livres'] > 0 ? 
                                    round(($stats['reservations_validees'] / $stats['total_livres']) * 100, 1) : 0;
                            @endphp
                            {{ $taux }}%
                        </h2>
                    </div>
                    <i class="fas fa-chart-line fa-2x opacity-50"></i>
                </div>
                <p class="mb-0">Livres réservés</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique livres par catégorie -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Livres par catégorie</h5>
            </div>
            <div class="card-body">
                <canvas id="categorieChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Graphique réservations par mois -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Réservations par mois</h5>
            </div>
            <div class="card-body">
                <canvas id="reservationChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top 5 livres populaires -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top 5 livres les plus réservés</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Livre</th>
                                <th>Réservations</th>
                                <th>Disponibilité</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($livresPopulaires as $livre)
                            <tr>
                                <td>
                                    <strong>{{ $livre->titre }}</strong><br>
                                    <small class="text-muted">{{ $livre->auteur }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $livre->reservations_count }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $livre->quantite_disponible > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $livre->quantite_disponible }} dispo
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 utilisateurs actifs -->
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Top 5 utilisateurs actifs</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Réservations</th>
                                <th>Rôle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($utilisateursActifs as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">{{ $user->email }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $user->reservations_count }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $user->role == 'admin' ? 'bg-warning' : 'bg-secondary' }}">
                                        {{ $user->role == 'admin' ? 'Admin' : 'Utilisateur' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts pour les graphiques -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique livres par catégorie
    const categorieCtx = document.getElementById('categorieChart').getContext('2d');
    
    new Chart(categorieCtx, {
        type: 'doughnut',
        data: {
            labels: @json($categorieLabels),
            datasets: [{
                data: @json($categorieData),
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
                    '#9966FF', '#FF9F40', '#8AC926', '#1982C4'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });

    // Graphique réservations par mois
    const reservationCtx = document.getElementById('reservationChart').getContext('2d');
    
    new Chart(reservationCtx, {
        type: 'line',
        data: {
            labels: @json($moisLabels),
            datasets: [{
                label: 'Réservations',
                data: @json($moisData),
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endsection