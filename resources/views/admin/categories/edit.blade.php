@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Modifier la catégorie</h1>
        <p class="text-muted mb-0">Modifiez les informations de "{{ $categorie->nom }}"</p>
    </div>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.categories.update', $categorie) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nom" class="form-label fw-bold">
                            Nom de la catégorie <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom', $categorie->nom) }}"
                               required
                               class="form-control form-control-lg">
                        @error('nom')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">
                            Description (optionnel)
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  class="form-control">{{ old('description', $categorie->description) }}</textarea>
                        @error('description')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Informations -->
                    <div class="card bg-light mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">📊 Informations sur cette catégorie</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="text-muted small mb-1">Nombre de livres</p>
                                    <p class="fw-bold">{{ $categorie->livres()->count() }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="text-muted small mb-1">Date de création</p>
                                    <p class="fw-bold">{{ $categorie->created_at->format('d/m/Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4">
                        <a href="{{ route('admin.categories.index') }}" 
                           class="btn btn-secondary me-3">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Danger Zone -->
        <div class="card border-danger mt-4">
            <div class="card-header bg-danger text-white">
                <h6 class="fw-bold mb-0">⚠️ Zone dangereuse</h6>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    La suppression de cette catégorie est irréversible. 
                    Assurez-vous qu'aucun livre n'est associé à cette catégorie.
                </p>
                <form action="{{ route('admin.categories.destroy', $categorie) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Êtes-vous ABSOLUMENT sûr de vouloir supprimer cette catégorie ? Cette action est irréversible.')"
                            class="btn btn-outline-danger">
                        <i class="fas fa-trash me-2"></i>Supprimer cette catégorie
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection