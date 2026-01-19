@extends('layouts.user')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-body">
                <!-- Info du livre -->
                <div class="card border-primary mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-primary mb-3">Livre à réserver</h5>
                        <div class="row">
                            <div class="col-md-9">
                                <h6 class="fw-bold mb-2">{{ $livre->titre }}</h6>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-user me-1"></i>{{ $livre->auteur }}
                                </p>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2">{{ $livre->categorie->nom }}</span>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>{{ $livre->quantite_disponible }} disponible(s)
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <img src="https://via.placeholder.com/80x100/3B82F6/FFFFFF?text=Livre" 
                                     alt="Livre" 
                                     class="img-fluid rounded border">
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('reservations.store', $livre) }}">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="date_debut" class="form-label fw-bold">
                                Date de début <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   id="date_debut" 
                                   name="date_debut" 
                                   value="{{ old('date_debut', date('Y-m-d')) }}"
                                   required
                                   class="form-control">
                            @error('date_debut')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                À partir d'aujourd'hui
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="date_fin" class="form-label fw-bold">
                                Date de fin <span class="text-danger">*</span>
                            </label>
                            <input type="date"
       id="date_fin"
       name="date_fin"
       max="{{ date('Y-m-d', strtotime('+14 days')) }}"
       required
       class="form-control">

                            @error('date_fin')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Après la date de début
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="commentaire" class="form-label fw-bold">
                            Commentaire (optionnel)
                        </label>
                        <textarea id="commentaire" 
                                  name="commentaire" 
                                  rows="3"
                                  class="form-control"
                                  placeholder="Ex: Pour un travail de recherche, lecture personnelle...">{{ old('commentaire') }}</textarea>
                        @error('commentaire')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Conditions -->
                    <div class="card border-info mb-4">
                        <div class="card-body">
                            <h6 class="fw-bold text-info mb-3">
                                <i class="fas fa-exclamation-circle me-2"></i>Conditions de réservation
                            </h6>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Une seule réservation active par utilisateur
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Durée maximum de 14 jours
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success me-2"></i>
                                    Validation par l'administrateur requise
                                </li>
                                <li>
                                    <i class="fas fa-check text-success me-2"></i>
                                    Annulation possible avant validation
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-4">
                        <a href="{{ route('livres.show', $livre) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Retour
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-bookmark me-2"></i> Confirmer la réservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection