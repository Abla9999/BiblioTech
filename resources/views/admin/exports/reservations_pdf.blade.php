<!DOCTYPE html>
<html>
<head>
    <title>Reservations</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h1>Liste des réservations</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Livre</th>
                <th>Utilisateur</th>
                <th>Date de réservation</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $res)
            <tr>
                <td>{{ $res->id }}</td>
                <td>{{ $res->livre->titre ?? 'N/A' }}</td>
                <td>{{ $res->user->name ?? 'N/A' }}</td>
                <td>
    {{ $res->date_debut->format('d/m/Y') }}
    au
    {{ $res->date_fin->format('d/m/Y') }}
    <br>
    {{ $res->created_at->format('H:i') }}
</td>


                <td>{{ $res->statut }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
