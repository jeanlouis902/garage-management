@extends('templates.layout')

@section('content')

<div class="container">
	<div class="card">
		<div class="mb-3">
			<h2 class="text-xl font-semibold">Détail du Technicien</h2>
		</div>

		<div class="grid grid-cols-1 gap-3">
			<div><span class="text-muted">Nom :</span> <strong>{{ $technicien->nom }}</strong></div>
			<div><span class="text-muted">Prénoms :</span> <strong>{{ $technicien->prenom }}</strong></div>
			<div><span class="text-muted">Spécialité :</span> <strong>{{ $technicien->specialite }}</strong></div>
		</div>

		<div class="mt-4">
			<a href="{{ route('techniciens.index') }}" class="btn">Retour à la liste</a>
		</div>
	</div>
</div>

@endsection