<!DOCTYPE html>
<html>
<head>
    <title>Livres</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
    </style>
</head>
<body>
    <h1>Liste des livres</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Catégorie</th>
                <th>Publié le</th>
            </tr>
        </thead>
        <tbody>
            @foreach($livres as $livre)
            <tr>
                <td>{{ $livre->id }}</td>
                <td>{{ $livre->titre }}</td>
                <td>{{ $livre->auteur }}</td>
                <td>{{ $livre->categorie }}</td>
                <td>{{ $livre->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
