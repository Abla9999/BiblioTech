<p>Bonjour {{ $reservation->user->name }},</p>

<p>Votre réservation du livre <strong>{{ $reservation->livre->titre }}</strong>
expire le <strong>{{ $reservation->date_fin->format('d/m/Y') }}</strong>.</p>

<p>Merci de rendre le livre à temps.</p>
