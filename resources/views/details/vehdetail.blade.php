@extends('templates.layout')

@section('content')

<div class="container">
	<div class="card">
		<h2 class="text-xl font-semibold mb-3">Détail du Véhicule</h2>

		<div class="grid grid-cols-1 gap-2">
			<div><span class="text-muted">Marque :</span> <strong>{{ $vehicule->marque }}</strong></div>
			<div><span class="text-muted">Modèle :</span> <strong>{{ $vehicule->modele }}</strong></div>
			<div><span class="text-muted">Immatriculation :</span> <strong>{{ $vehicule->immatriculation }}</strong></div>
			<div><span class="text-muted">Couleur :</span> <strong>{{ $vehicule->couleur }}</strong></div>
			<div><span class="text-muted">Année :</span> <strong>{{ $vehicule->annee }}</strong></div>
			<div><span class="text-muted">Kilométrage :</span> <strong>{{ $vehicule->kilometrage }}</strong></div>
			<div><span class="text-muted">Carrosserie :</span> <strong>{{ $vehicule->carrosserie }}</strong></div>
			<div><span class="text-muted">Énergie :</span> <strong>{{ $vehicule->energie }}</strong></div>
			<div><span class="text-muted">Boîte :</span> <strong>{{ $vehicule->boite }}</strong></div>
		</div>

		<div class="mt-4">
			<a href="{{ route('vehicules.index') }}" class="btn">Retour à la liste</a>
		</div>
	</div>
</div>

@endsection