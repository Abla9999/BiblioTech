@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Ajouter un nouveau livre</h1>
        <p class="text-muted mb-0">Remplissez le formulaire pour ajouter un livre au catalogue</p>
    </div>
    <a href="{{ route('admin.livres.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Retour
    </a>
</div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('admin.livres.store') }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="titre" class="form-label fw-bold">
                                Titre du livre <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="titre" 
                                   name="titre" 
                                   value="{{ old('titre') }}"
                                   required
                                   class="form-control form-control-lg"
                                   placeholder="Ex: Le Petit Prince">
                            @error('titre')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="auteur" class="form-label fw-bold">
                                Auteur <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   id="auteur" 
                                   name="auteur" 
                                   value="{{ old('auteur') }}"
                                   required
                                   class="form-control"
                                   placeholder="Ex: Antoine de Saint-Exupéry">
                            @error('auteur')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="categorie_id" class="form-label fw-bold">
                                Catégorie <span class="text-danger">*</span>
                            </label>
                            <select id="categorie_id" 
                                    name="categorie_id" 
                                    required
                                    class="form-control">
                                <option value="">Sélectionnez une catégorie</option>
                                @foreach($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                                        {{ $categorie->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('categorie_id')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="date_publication" class="form-label fw-bold">
                                Date de publication <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   id="date_publication" 
                                   name="date_publication" 
                                   value="{{ old('date_publication') }}"
                                   required
                                   class="form-control">
                            @error('date_publication')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="isbn" class="form-label fw-bold">
                                ISBN (optionnel)
                            </label>
                            <input type="text" 
                                   id="isbn" 
                                   name="isbn" 
                                   value="{{ old('isbn') }}"
                                   class="form-control"
                                   placeholder="Ex: 978-3-16-148410-0">
                            @error('isbn')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="quantite_total" class="form-label fw-bold">
                                Nombre d'exemplaires <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   id="quantite_total" 
                                   name="quantite_total" 
                                   value="{{ old('quantite_total', 1) }}"
                                   min="1"
                                   required
                                   class="form-control">
                            @error('quantite_total')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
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
                                  placeholder="Décrivez le livre...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4">
                        <a href="{{ route('admin.livres.index') }}" 
                           class="btn btn-secondary me-3">
                            Annuler
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Créer le livre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection