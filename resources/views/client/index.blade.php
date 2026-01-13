<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Liste des Clients</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
    <x-app-layout>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            Liste des clients
        </div>
        <div class="card-body">
            <form method="GET" class="row mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Nom ou Téléphone">
                </div>

                <div class="col-md-4">
                    <select name="statut" class="form-select">
                        <option value="">Tous les statuts</option>
                        <option value="gagner">Gagné</option>
                        <option value="negociation">En négociation</option>
                        <option value="perdu">Perdu</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary">Filtrer</button>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                        <th>Email</th>
                        <th>Localisation</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $client)
                    <tr>
                        <td>{{ $client->nom }}</td>
                        <td>{{ $client->prenom }}</td>
                        <td>{{ $client->telephone }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->localisation }}</td>
                        <td>
                            <span class="badge 
                                {{ $client->statut == 'gagner' ? 'bg-success' : 
                                ($client->statut == 'perdu' ? 'bg-danger' : 'bg-warning') }}">
                                {{ ucfirst($client->statut) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('client.edit', $client->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            
                            <form action="{{ route('client.destroy', $client->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce client ?')">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!--pagination-->
            {{ $clients->links('pagination::bootstrap-5') }}

        </div>
    </div>
</div>

</body>
</html>
</x-app-layout>
