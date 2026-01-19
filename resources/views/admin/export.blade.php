@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Export des Données</h1>
        <p class="text-muted mb-0">Exportez vos données en différents formats</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Export Livres -->
    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="fas fa-book text-primary fs-2"></i>
                </div>
                <h5 class="card-title fw-bold mb-3">Livres</h5>
                <p class="text-muted mb-4">Exportez la liste complète des livres avec tous les détails</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.export.livres', ['format' => 'excel']) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Excel
                    </a>
                    <a href="{{ route('admin.export.livres', ['format' => 'pdf']) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>PDF
                    </a>
                    <a href="{{ route('admin.export.livres', ['format' => 'csv']) }}" class="btn btn-info">
                        <i class="fas fa-file-csv me-2"></i>CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Utilisateurs -->
    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="fas fa-users text-success fs-2"></i>
                </div>
                <h5 class="card-title fw-bold mb-3">Utilisateurs</h5>
                <p class="text-muted mb-4">Exportez la liste des utilisateurs avec leurs statistiques</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.export.utilisateurs') }}" class="btn btn-success">
    <i class="fas fa-file-csv me-2"></i>CSV
</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Réservations -->
    <div class="col-md-4 mb-4">
        <div class="card shadow h-100">
            <div class="card-body text-center">
                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="fas fa-calendar-check text-info fs-2"></i>
                </div>
                <h5 class="card-title fw-bold mb-3">Réservations</h5>
                <p class="text-muted mb-4">Exportez l'historique complet des réservations</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.export.reservations', ['format' => 'excel']) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Excel
                    </a>
                    <a href="{{ route('admin.export.reservations', ['format' => 'pdf']) }}" class="btn btn-danger">
                        <i class="fas fa-file-pdf me-2"></i>PDF
                    </a>
                    <a href="{{ route('admin.export.reservations', ['format' => 'csv']) }}" class="btn btn-info">
                        <i class="fas fa-file-csv me-2"></i>CSV
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export personnalisé -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">🛠️ Export personnalisé</h5>
                <form method="POST" action="{{ route('admin.export.custom') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Type de données</label>
                            <select name="type" class="form-control" required>
                                <option value="">Sélectionnez un type</option>
                                <option value="livres">Livres</option>
                                <option value="users">Utilisateurs</option>
                                <option value="reservations">Réservations</option>
                                <option value="statistiques">Statistiques</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Format</label>
                            <select name="format" class="form-control" required>
                                <option value="">Sélectionnez un format</option>
                                <option value="excel">Excel (.xlsx)</option>
                                <option value="pdf">PDF (.pdf)</option>
                                <option value="csv">CSV (.csv)</option>
                                <option value="json">JSON (.json)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date début (optionnel)</label>
                            <input type="date" name="date_debut" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date fin (optionnel)</label>
                            <input type="date" name="date_fin" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Trier par</label>
                            <select name="tri" class="form-control">
                                <option value="date_desc">Date (récent)</option>
                                <option value="date_asc">Date (ancien)</option>
                                <option value="nom_asc">Nom (A-Z)</option>
                                <option value="nom_desc">Nom (Z-A)</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-download me-2"></i>Générer l'export
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Historique des exports -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">📋 Historique des exports récents</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Format</th>
                                <th>Filtres</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tbody>
@foreach($exports as $export)
<tr>
    <td>{{ $export->created_at->format('d/m/Y H:i') }}</td>
    <td><span class="badge bg-primary">{{ $export->type }}</span></td>
    <td>
        @if($export->format == 'excel')
            <span class="badge bg-success">Excel</span>
        @elseif($export->format == 'pdf')
            <span class="badge bg-danger">PDF</span>
        @else
            <span class="badge bg-info">{{ $export->format }}</span>
        @endif
    </td>
    <td class="text-muted small">{{ $export->filtres }}</td>
    <td>
        <button class="btn btn-sm btn-outline-primary">
            <i class="fas fa-redo"></i> Regénérer
        </button>
    </td>
</tr>
@endforeach
</tbody>

                            @foreach($exports as $export)
                            <tr>
                                <td>
    {{ $export->created_at ? $export->created_at->format('d/m/Y H:i') : 'N/A' }}
</td>

                                <td>
                                    <span class="badge bg-primary">{{ $export['type'] }}</span>
                                </td>
                                <td>
                                    @if($export['format'] == 'Excel')
                                        <span class="badge bg-success">Excel</span>
                                    @elseif($export['format'] == 'PDF')
                                        <span class="badge bg-danger">PDF</span>
                                    @else
                                        <span class="badge bg-info">{{ $export['format'] }}</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $export['filtres'] }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-redo"></i> Regénérer
                                    </button>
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

<!-- Conseils -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card bg-light border">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3">💡 Conseils d'export</h5>
                <div class="row">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-excel text-success me-2"></i>
                            <div>
                                <p class="fw-bold mb-0">Excel</p>
                                <p class="text-muted small mb-0">Pour analyse et calculs</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-pdf text-danger me-2"></i>
                            <div>
                                <p class="fw-bold mb-0">PDF</p>
                                <p class="text-muted small mb-0">Pour impression et partage</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-csv text-info me-2"></i>
                            <div>
                                <p class="fw-bold mb-0">CSV</p>
                                <p class="text-muted small mb-0">Pour import dans d'autres systèmes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-file-code text-warning me-2"></i>
                            <div>
                                <p class="fw-bold mb-0">JSON</p>
                                <p class="text-muted small mb-0">Pour développement et API</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection