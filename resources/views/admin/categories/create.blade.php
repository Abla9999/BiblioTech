@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Ajouter une nouvelle catégorie</h1>
        <p class="text-muted mb-0">Créez une nouvelle catégorie pour organiser vos livres</p>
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
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="nom" class="form-label fw-bold">
                            Nom de la catégorie <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               id="nom" 
                               name="nom" 
                               value="{{ old('nom') }}"
                               required
                               class="form-control form-control-lg"
                               placeholder="Ex: Science-Fiction, Roman, Histoire...">
                        @error('nom')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Le nom doit être unique et descriptif.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">
                            Description (optionnel)
                        </label>
                        <textarea id="description" 
                                  name="description" 
                                  rows="4"
                                  class="form-control"
                                  placeholder="Décrivez cette catégorie...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Une description aide à mieux comprendre le contenu de cette catégorie.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4">
                        <a href="{{ route('admin.categories.index') }}" 
                           class="btn btn-secondary me-3">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Créer la catégorie
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Exemples -->
        <div class="card mt-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">📋 Exemples de catégories</h6>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li><span class="badge bg-primary me-2">Roman</span></li>
                            <li><span class="badge bg-primary me-2">Science-Fiction</span></li>
                            <li><span class="badge bg-primary me-2">Fantasy</span></li>
                            <li><span class="badge bg-primary me-2">Policier</span></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled">
                            <li><span class="badge bg-primary me-2">Biographie</span></li>
                            <li><span class="badge bg-primary me-2">Histoire</span></li>
                            <li><span class="badge bg-primary me-2">Science</span></li>
                            <li><span class="badge bg-primary me-2">Informatique</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection