@extends('templates.layout')

@section('content')

<div class="container-fluid">
    <h1>Résultats de recherche</h1>
    
    @if(empty($query))
        <p class="text-muted">Veuillez entrer un terme de recherche.</p>
    @else
        <p>Résultats pour : <strong>{{ $query }}</strong></p>
        
        @if($vehicules->isEmpty() && $techniciens->isEmpty() && $reparations->isEmpty())
            <div class="alert alert-info">Aucun résultat trouvé pour "{{ $query }}"</div>
        @else
            <!-- Résultats Véhicules -->
            @if(!$vehicules->isEmpty())
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Véhicules ({{ $vehicules->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Immatriculation</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Année</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vehicules as $vehicule)
                                <tr>
                                    <td>{{ $vehicule->immatriculation }}</td>
                                    <td>{{ $vehicule->marque }}</td>
                                    <td>{{ $vehicule->modele }}</td>
                                    <td>{{ $vehicule->annee }}</td>
                                    <td>
                                        <a href="{{ route('vehicules.show', $vehicule->id) }}" class="btn btn-sm btn-info">Voir</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Résultats Techniciens -->
            @if(!$techniciens->isEmpty())
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Techniciens ({{ $techniciens->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Spécialité</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($techniciens as $technicien)
                                <tr>
                                    <td>{{ $technicien->nom }}</td>
                                    <td>{{ $technicien->prenom }}</td>
                                    <td>{{ $technicien->specialite }}</td>
                                    <td>
                                        <a href="{{ route('techniciens.show', $technicien->id) }}" class="btn btn-sm btn-info">Voir</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Résultats Réparations -->
            @if(!$reparations->isEmpty())
                <div class="card mb-4">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0">Réparations ({{ $reparations->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Objet</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reparations as $reparation)
                                <tr>
                                    <td>{{ $reparation->objet_reparation }}</td>
                                    <td>{{ \Carbon\Carbon::parse($reparation->date)->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('reparations.show', $reparation->id) }}" class="btn btn-sm btn-info">Voir</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endif
    @endif
</div>

@endsection
