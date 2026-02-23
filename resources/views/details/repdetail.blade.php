@extends('templates.layout')

@section('content')

<h2>Détails de la réparation</h2>

<p>Technicien: {{ $reparation->technicien_id }}</p>
<p>Véhicule: {{ $reparation->vehicule_id }}</p>
<p>Objet / Description: {{ $reparation->objet_reparation }}</p>
<p>Date: {{ $reparation->date }}</p>
<p>Durée main d'oeuvre: {{ $reparation->duree_main_oeuvre }}</p>

<a href="{{ route('reparations.index') }}">Retour à la liste</a>

@endsection
