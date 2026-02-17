@extends('templates.layout')
@section('content')

<h2>Détail du Technicien</h2>
<p><strong>Nom : </strong>{{ $technicien->nom }}</p>
<p><strong>Prenoms : </strong>{{ $technicien->prenom }}</p>
<p><strong>Spécialité : </strong>{{ $technicien->specialite}}</p>
<a href="{{ route('home') }}">Retour à l'accueil</a>

@endsection