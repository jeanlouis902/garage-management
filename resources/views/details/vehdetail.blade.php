@extends('templates.layout')
@section('content')

<h2>Détail du Véhicule</h2>
<p><strong>Marque : </strong>{{ $vehicule->marque }}</p>
<p><strong>Modéle : </strong>{{ $vehicule->modele }}</p>
<p><strong>Immatriculation : </strong>{{ $vehicule->immatriculation}}</p>
<p><strong>Couleur : </strong>{{ $vehicule->couleur }}</p>
<p><strong>Année : </strong>{{ $vehicule->annee }}</p>
<p><strong>Kilométrage : </strong>{{ $vehicule->kilometrage }}</p>
<p><strong>Carrosserie : </strong>{{ $vehicule->carrosserie }}</p>
<p><strong>Energie : </strong>{{ $vehicule->energie }}</p>
<p><strong>Boite : </strong>{{ $vehicule->boite }}</p>
<a href="{{ route('home') }}">Retour à l'accueil</a>

@endsection