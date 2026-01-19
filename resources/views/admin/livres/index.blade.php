@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Gestion des Livres</h1>
        <p class="text-muted mb-0">Ajouter, modifier ou supprimer des livres</p>
    </div>
    <a href="{{ route('admin.livres.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Ajouter un livre
    </a>
</div>
@endsection

@section('content')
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

<!-- Filtres -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.livres.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Rechercher</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Titre ou auteur..."
                       class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie" class="form-control">
                    <option value="">Toutes</option>
                    @foreach(\App\Models\Categorie::all() as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Disponibilité</label>
                <select name="disponible" class="form-control">
                    <option value="">Tous</option>
                    <option value="1" {{ request('disponible') == '1' ? 'selected' : '' }}>Disponibles</option>
                    <option value="0" {{ request('disponible') == '0' ? 'selected' : '' }}>Indisponibles</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i>Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Table des livres -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Livre</th>
                        <th>Catégorie</th>
                        <th>Disponibilité</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livres as $livre)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-book text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $livre->titre }}</div>
                                        <div class="text-muted small">{{ $livre->auteur }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $livre->categorie->nom }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-3" style="width: 100px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ ($livre->quantite_disponible / $livre->quantite_total) * 100 }}%">
                                        </div>
                                    </div>
                                    <span class="fw-bold {{ $livre->quantite_disponible > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $livre->quantite_disponible }}/{{ $livre->quantite_total }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-muted">
                                {{ $livre->date_publication->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.livres.show', $livre) }}" 
                                       class="btn btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.livres.edit', $livre) }}" 
                                       class="btn btn-outline-success" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.livres.destroy', $livre) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')"
                                                class="btn btn-outline-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-book-open fs-1 mb-3"></i>
                                <p class="h5">Aucun livre trouvé</p>
                                <p class="mb-0">Ajoutez votre premier livre !</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($livres->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $livres->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<!-- Statistiques -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary bg-opacity-10 border-primary border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-primary small fw-bold mb-1">Total livres</p>
                        <h2 class="fw-bold text-primary">{{ $livres->total() }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-book text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success bg-opacity-10 border-success border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-success small fw-bold mb-1">Disponibles</p>
                        <h2 class="fw-bold text-success">
                            {{ \App\Models\Livre::where('quantite_disponible', '>', 0)->count() }}
                        </h2>
                    </div>
                    <div class="bg-success bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-check-circle text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info bg-opacity-10 border-info border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-info small fw-bold mb-1">En réservation</p>
                        <h2 class="fw-bold text-info">
                            {{ \App\Models\Reservation::whereIn('statut', ['en_attente', 'validee'])->count() }}
                        </h2>
                    </div>
                    <div class="bg-info bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-bookmark text-info fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection