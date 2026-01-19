@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Gestion des Catégories</h1>
        <p class="text-muted mb-0">Organisez vos livres par catégories</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Ajouter une catégorie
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

<!-- Table des catégories -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Nombre de livres</th>
                        <th>Date création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $categorie)
                        <tr>
                            <td class="fw-bold">#{{ $categorie->id }}</td>
                            <td>
                                <span class="badge bg-primary fs-6">{{ $categorie->nom }}</span>
                            </td>
                            <td>
                                @if($categorie->description)
                                    <p class="mb-0 text-muted">{{ Str::limit($categorie->description, 50) }}</p>
                                @else
                                    <span class="text-muted fst-italic">Aucune description</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $categorie->livres()->count() }} livre(s)
                                </span>
                            </td>
                            <td class="text-muted">
                                {{ $categorie->created_at->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.categories.edit', $categorie) }}" 
                                       class="btn btn-outline-primary" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $categorie) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')"
                                                class="btn btn-outline-danger" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fs-1 mb-3"></i>
                                <p class="h5">Aucune catégorie trouvée</p>
                                <p class="mb-0">Ajoutez votre première catégorie !</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Statistiques -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">Total catégories</p>
                        <h2 class="fw-bold mb-0">{{ $categories->total() }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-folder fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">Catégories utilisées</p>
                        <h2 class="fw-bold mb-0">
                            {{ \App\Models\Categorie::has('livres')->count() }}
                        </h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-bookmark fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-white-50 small mb-1">Livres par catégorie</p>
                        <h2 class="fw-bold mb-0">
                            {{ \App\Models\Livre::count() > 0 ? round(\App\Models\Livre::count() / \App\Models\Categorie::count(), 1) : 0 }}
                        </h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-chart-bar fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection