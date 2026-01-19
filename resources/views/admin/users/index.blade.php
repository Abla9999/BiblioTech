@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Gestion des Utilisateurs</h1>
        <p class="text-muted mb-0">Gérez les comptes des utilisateurs et administrateurs</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus me-2"></i>Ajouter un utilisateur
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
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Rechercher</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Nom ou email..."
                       class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Rôle</label>
                <select name="role" class="form-control">
                    <option value="">Tous les rôles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Administrateurs</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Utilisateurs</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tri par</label>
                <select name="sort" class="form-control">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus récents</option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus anciens</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nom (A-Z)</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nom (Z-A)</option>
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

<!-- Table des utilisateurs -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Utilisateur</th>
                        <th>Rôle</th>
                        <th>Date d'inscription</th>
                        <th>Réservations</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="{{ $user->role == 'admin' ? 'bg-purple' : 'bg-primary' }} bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user {{ $user->role == 'admin' ? 'text-purple' : 'text-primary' }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $user->name }}</div>
                                        <div class="text-muted small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->role == 'admin')
                                    <span class="badge bg-purple">
                                        <i class="fas fa-crown me-1"></i> Administrateur
                                    </span>
                                @else
                                    <span class="badge bg-primary">
                                        <i class="fas fa-user me-1"></i> Utilisateur
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-medium">{{ $user->created_at->format('d/m/Y') }}</div>
                                <div class="text-muted small">{{ $user->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-3" style="width: 100px;">
                                        @php
                                            $reservationsTotal = $user->reservations()->count();
                                            $reservationsActive = $user->reservations()->whereIn('statut', ['en_attente', 'validee'])->count();
                                            $percentage = $reservationsTotal > 0 ? ($reservationsActive / $reservationsTotal) * 100 : 0;
                                        @endphp
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
                                    <span class="fw-medium">
                                        {{ $reservationsActive }} active(s)
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="btn btn-outline-primary" title="Voir">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="btn btn-outline-success" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')"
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
                                <i class="fas fa-users fs-1 mb-3"></i>
                                <p class="h5">Aucun utilisateur trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links('pagination::bootstrap-5') }}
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
                        <p class="text-primary small fw-bold mb-1">Total utilisateurs</p>
                        <h2 class="fw-bold text-primary">{{ \App\Models\User::count() }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-users text-primary fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-purple bg-opacity-10 border-purple border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-purple small fw-bold mb-1">Administrateurs</p>
                        <h2 class="fw-bold text-purple">
                            {{ \App\Models\User::where('role', 'admin')->count() }}
                        </h2>
                    </div>
                    <div class="bg-purple bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-crown text-purple fs-4"></i>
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
                        <p class="text-success small fw-bold mb-1">Utilisateurs actifs</p>
                        <h2 class="fw-bold text-success">
                            {{ \App\Models\User::whereHas('reservations', function($q) {
                                $q->whereIn('statut', ['en_attente', 'validee']);
                            })->count() }}
                        </h2>
                    </div>
                    <div class="bg-success bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-user-check text-success fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection