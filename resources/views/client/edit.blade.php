<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Client</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<x-app-layout>
<div class="container mt-5">
    <div class="col-md-6 mx-auto">

        <div class="card shadow">
            <div class="card-header bg-warning">
                Modifier le client
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('client.update', $client->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ $client->nom }}">
                    </div>

                    <div class="mb-3">
                        <label>Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ $client->prenom }}">
                    </div>

                    <div class="mb-3">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" class="form-control" value="{{ $client->telephone }}">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $client->email }}">
                    </div>

                    <div class="mb-3">
                        <label>Localisation</label>
                        <input type="text" name="localisation" class="form-control" value="{{ $client->localisation }}">
                    </div>

                    <button class="btn btn-success w-100">Mettre à jour</button>
                </form>
            </div>
        </div>

    </div>
</div>
</x-app-layout>
</body>
</html>
