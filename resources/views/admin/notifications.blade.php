@extends('layouts.admin')

@section('header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h2 fw-bold mb-2">Notifications</h1>
        <p class="text-muted mb-0">Gérez les notifications et alertes du système</p>
    </div>
    <div>
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#sendNotificationModal">
            <i class="fas fa-bell me-2"></i>Nouvelle notification
        </button>
        <button class="btn btn-outline-secondary" onclick="markAllAsRead()">
            <i class="fas fa-check-double me-2"></i>Tout marquer comme lu
        </button>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
        <!-- Liste des notifications -->
        <div class="card shadow mb-4">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Notifications récentes</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-outline-primary active" onclick="filterNotifications('all')">Toutes</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="filterNotifications('unread')">Non lues</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="filterNotifications('system')">Système</button>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="filterNotifications('user')">Utilisateurs</button>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush" id="notificationsList">

                    <!-- Réservations en attente -->
                    @foreach($reservationsEnAttente as $reservation)
                    <div class="list-group-item list-group-item-action border-0 py-3 notification-item" data-type="reservation" data-read="false">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-calendar-check text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">Nouvelle réservation</h6>
                                    <small class="text-muted">{{ $reservation->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 text-muted">{{ $reservation->user->name }} a réservé "{{ $reservation->livre->titre }}"</p>
                                <div class="mt-2">
                                    <a href="{{ route('admin.reservations.show', $reservation->id) }}" class="btn btn-sm btn-outline-success me-2">Voir la réservation</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Stock faible -->
                    @foreach($livresStockBas as $livre)
                    <div class="list-group-item list-group-item-action border-0 py-3 notification-item" data-type="system" data-read="false">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-exclamation-triangle text-danger"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">Stock faible</h6>
                                    <small class="text-muted">{{ now()->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 text-muted">Il reste {{ $livre->quantite_disponible }} exemplaire(s) de "{{ $livre->titre }}"</p>
                                <div class="mt-2">
                                    <a href="{{ route('admin.livres.edit', $livre->id) }}" class="btn btn-sm btn-outline-primary me-2">Voir le livre</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Réservations expirant bientôt -->
                    @foreach($reservationsExpirant as $reservation)
                    <div class="list-group-item list-group-item-action border-0 py-3 notification-item" data-type="reservation" data-read="false">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">Réservation bientôt expirée</h6>
                                    <small class="text-muted">{{ $reservation->date_fin }}</small>
                                </div>
                                <p class="mb-1 text-muted">{{ $reservation->user->name }} – "{{ $reservation->livre->titre }}"</p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Nouveaux utilisateurs -->
                    @foreach($nouveauxUtilisateurs as $user)
                    <div class="list-group-item list-group-item-action border-0 py-3 notification-item" data-type="user" data-read="false">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <div class="bg-info bg-opacity-10 rounded-circle p-2">
                                    <i class="fas fa-user text-info"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 fw-bold">Nouvel utilisateur</h6>
                                    <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 text-muted">{{ $user->name }} vient de s'inscrire.</p>
                                <div class="mt-2">
    <a href="{{ route('admin.users.show', $user->id) }}"
   class="btn btn-sm btn-outline-primary">
   Voir l'utilisateur
</a>

</div>

                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>

        <!-- Statistiques notifications -->
        <div class="card shadow mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Statistiques des notifications</h5>
            </div>
            <div class="card-body">
                <div class="row text-center mb-4">
                    <!-- Total notifications -->
                    <div class="col-6">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                            <i class="fas fa-bell text-primary fs-4"></i>
                        </div>
                        <h3 class="fw-bold">{{ $reservationsEnAttente->count() + $livresStockBas->count() + $reservationsExpirant->count() + $nouveauxUtilisateurs->count() }}</h3>
                        <p class="text-muted small">Total notifications</p>
                    </div>
                    
                    <!-- Notifications en attente -->
                    <div class="col-6">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 60px; height: 60px;">
                            <i class="fas fa-envelope text-warning fs-4"></i>
                        </div>
                        <h3 class="fw-bold">{{ $reservationsEnAttente->count() }}</h3>
                        <p class="text-muted small">En attente</p>
                    </div>
                </div>

                <!-- Répartition par type -->
                <h6 class="fw-bold mb-3">Répartition par type</h6>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-danger me-2"></i> Stock faible</span>
                        <span class="badge bg-danger rounded-pill">{{ $livresStockBas->count() }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-success me-2"></i> Réservations en attente</span>
                        <span class="badge bg-success rounded-pill">{{ $reservationsEnAttente->count() }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-warning me-2"></i> Réservations expirant bientôt</span>
                        <span class="badge bg-warning rounded-pill">{{ $reservationsExpirant->count() }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-circle text-info me-2"></i> Nouveaux utilisateurs</span>
                        <span class="badge bg-info rounded-pill">{{ $nouveauxUtilisateurs->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Paramètres notifications -->
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Paramètres des notifications</h5>
            </div>
            <div class="card-body">
                <form id="notificationSettings">
                    <div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" id="emailNotifications" name="email_notifications" {{ auth()->user()->email_notifications ? 'checked' : '' }}>
    <label class="form-check-label" for="emailNotifications">Notifications par email</label>
</div>

<div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" id="reservationAlerts"  name="reservation_alerts" {{ auth()->user()->reservation_alerts ? 'checked' : '' }}>
    <label class="form-check-label" for="reservationAlerts">Alertes nouvelles réservations</label>
</div>

<div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" id="lowStockAlerts" name="low_stock_alerts" {{ auth()->user()->low_stock_alerts ? 'checked' : '' }}>
    <label class="form-check-label" for="lowStockAlerts">Alertes stock faible</label>
</div>

<div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" id="userRegistrationAlerts" name="user_registration_alerts" {{ auth()->user()->user_registration_alerts ? 'checked' : '' }}>
    <label class="form-check-label" for="userRegistrationAlerts">Alertes nouveaux utilisateurs</label>
</div>

                    <button type="submit" class="btn btn-primary w-100">Enregistrer les paramètres</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'envoi de notification -->
<div class="modal fade" id="sendNotificationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Envoyer une notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="sendNotificationForm">
                    <div class="mb-3">
                        <label for="notificationTitle" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="notificationTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="notificationMessage" class="form-label">Message</label>
                        <textarea class="form-control" id="notificationMessage" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="notificationType" class="form-label">Type</label>
                        <select class="form-control" id="notificationType" required>
                            <option value="info">Information</option>
                            <option value="warning">Avertissement</option>
                            <option value="danger">Urgent</option>
                            <option value="success">Succès</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notificationRecipient" class="form-label">Destinataire</label>
                        <select class="form-control" id="notificationRecipient" required>
                            <option value="all">Tous les utilisateurs</option>
                            <option value="admins">Administrateurs seulement</option>
                            <option value="specific">Utilisateur spécifique</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="sendNotification()">Envoyer</button>
            </div>
        </div>
    </div>
</div>

<style>
.notification-item:hover { background-color: #f8f9fa; }
.notification-item.unread { background-color: #f0f7ff; }
</style>

<script>
function filterNotifications(type) {
    const items = document.querySelectorAll('.notification-item');
    items.forEach(item => {
        if (type === 'all') { item.style.display = 'flex'; }
        else if (type === 'unread') { item.style.display = item.dataset.read==='false' ? 'flex':'none'; }
        else { item.style.display = item.dataset.type===type ? 'flex':'none'; }
    });
    document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
}

function markAsRead(button) {
    const item = button.closest('.notification-item');
    item.dataset.read='true';
    item.classList.remove('unread');
    button.textContent='Marqué comme lu';
    button.disabled=true;
    button.classList.remove('btn-outline-secondary');
    button.classList.add('btn-outline-success');
}

function markAllAsRead() {
    document.querySelectorAll('.notification-item').forEach(item => {
        item.dataset.read='true';
        item.classList.remove('unread');
        const button = item.querySelector('button[onclick="markAsRead(this)"]');
        if(button){ button.textContent='Marqué comme lu'; button.disabled=true; button.classList.replace('btn-outline-secondary','btn-outline-success'); }
    });
    alert('Toutes les notifications ont été marquées comme lues.');
}

function sendNotification() {
    const title=document.getElementById('notificationTitle').value;
    const message=document.getElementById('notificationMessage').value;
    const type=document.getElementById('notificationType').value;
    const recipient=document.getElementById('notificationRecipient').value;
    alert(`Notification envoyée !\nTitre: ${title}\nDestinataire: ${recipient}`);
    const modal=bootstrap.Modal.getInstance(document.getElementById('sendNotificationModal'));
    modal.hide();
    document.getElementById('sendNotificationForm').reset();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.notification-item[data-read="false"]').forEach(item => item.classList.add('unread'));
});

document.getElementById('notificationSettings').addEventListener('submit', function(e){
    e.preventDefault();

    fetch("{{ route('admin.notifications.settings') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            email_notifications: document.getElementById('emailNotifications').checked ? 1 : 0,
            reservation_alerts: document.getElementById('reservationAlerts').checked ? 1 : 0,
            low_stock_alerts: document.getElementById('lowStockAlerts').checked ? 1 : 0,
            user_registration_alerts: document.getElementById('userRegistrationAlerts').checked ? 1 : 0,
        })
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(() => alert("Erreur"));
});



  


</script>
@endsection
