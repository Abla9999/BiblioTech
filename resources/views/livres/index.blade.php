@extends('layouts.user')

@section('content')
<div class="mb-4">
    <h1 class="h2 fw-bold mb-2">Catalogue des Livres</h1>
    <p class="text-muted">Découvrez et réservez des livres parmi notre collection</p>
</div>

<!-- Recherche et filtres -->
<div class="card shadow mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('livres.index') }}">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Rechercher par titre ou auteur...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="categorie" class="form-control">
                        <option value="">Toutes les catégories</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ request('categorie') == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(request()->has('search'))
<div class="alert alert-info mb-4">
    <i class="fas fa-info-circle me-2"></i>
    Résultats pour la recherche : <strong>"{{ request('search') }}"</strong>
</div>
@endif

<!-- Liste des livres -->
@if($livres->isEmpty())
<div class="card shadow text-center py-5">
    <div class="card-body">
        <i class="fas fa-book-open fs-1 text-muted mb-3"></i>
        <h5 class="card-title">Aucun livre trouvé</h5>
        <p class="card-text text-muted">
            @if(request()->has('search') || request()->has('categorie'))
                Essayez de modifier vos critères de recherche.
            @else
                Aucun livre disponible pour le moment.
            @endif
        </p>
        @if(request()->has('search') || request()->has('categorie'))
            <a href="{{ route('livres.index') }}" class="btn btn-primary mt-2">
                Voir tous les livres
            </a>
        @endif
    </div>
</div>
@else
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach($livres as $livre)
    <div class="col">
        <div class="card h-100 shadow-sm hover-shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="badge bg-primary">{{ $livre->categorie->nom }}</span>
                    <span class="badge {{ $livre->est_disponible ? 'bg-success' : 'bg-danger' }}">
    {{ $livre->est_disponible ? 'Disponible' : 'Déjà réservé' }}
</span>

                </div>
                <h5 class="card-title fw-bold">{{ $livre->titre }}</h5>
                <h6 class="card-subtitle mb-3 text-muted">Par {{ $livre->auteur }}</h6>
                <p class="card-text text-muted small">
                    {{ Str::limit($livre->description, 150) }}
                </p>
                <div class="text-muted small mb-3">
                    <i class="fas fa-calendar me-1"></i>
                    {{ $livre->date_publication->format('d/m/Y') }}
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('livres.show', $livre) }}" class="btn btn-sm btn-outline-primary">
                        Voir détails
                    </a>
                    
                        
                    @if($livre->est_disponible)
    <a href="{{ route('reservations.create', $livre) }}" 
       class="btn btn-sm btn-primary">
        Réserver
    </a>
@else
    <button class="btn btn-sm btn-secondary" disabled>
        Déjà réservé
    </button>
@endif

                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
@if($livres->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Page navigation">
            <ul class="pagination">
                @if($livres->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $livres->previousPageUrl() }}">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                @endif

                @foreach(range(1, $livres->lastPage()) as $page)
                    <li class="page-item {{ $page == $livres->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $livres->url($page) }}">{{ $page }}</a>
                    </li>
                @endforeach

                @if($livres->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $livres->nextPageUrl() }}">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
@endif
@endif
@endsection