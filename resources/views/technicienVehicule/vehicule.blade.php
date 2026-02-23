@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Ajouter un véhicule</h2>

        <form action="{{ route('vehicules.store') }}" method="post">
            @csrf

            <div class="form-row">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" name="immatriculation" id="immatriculation" placeholder="immatriculation" value="{{ old('immatriculation') }}">
            </div>

            <div class="form-row">
                <label for="marque">Marque</label>
                <input type="text" name="marque" id="marque" placeholder="marque du véhicule" value="{{ old('marque') }}">
            </div>

            <div class="form-row">
                <label for="modele">Modèle</label>
                <input type="text" name="modele" id="modele" placeholder="modèle" value="{{ old('modele') }}">
            </div>

            <div class="form-row">
                <label for="couleur">Couleur</label>
                <input type="text" name="couleur" id="couleur" placeholder="couleur du véhicule" value="{{ old('couleur') }}">
            </div>

            <div class="form-row">
                <label for="annee">Année</label>
                <input type="text" name="annee" id="annee" placeholder="année" value="{{ old('annee') }}">
            </div>

            <div class="form-row">
                <label for="kilometrage">Kilométrage</label>
                <input type="text" name="kilometrage" id="kilometrage" placeholder="Km" value="{{ old('kilometrage') }}">
            </div>

            <div class="form-row">
                <label for="carrosserie">Carrosserie</label>
                <select name="carrosserie" id="carrosserie">
                        <option value="">choose...</option>
                        <option value="Berline">Berline</option>
                        <option value="Break">Break</option>
                        <option value="Citadine">Citadine</option>
                        <option value="Coupé">Coupé</option>
                        <option value="Cabriolet">Cabriolet</option>
                        <option value="SUV">SUV</option>
                        <option value="Pick-up">Pick-up</option>
                        <option value="Monospace">Monospace</option>
                        <option value="Hatchback">Hatchback</option>
                        <option value="Utilitaire">Utilitaire</option>
                </select>
            </div>

            <div class="form-row">
                <label for="energie">Energie</label>
                <select name="energie" id="energie">
                        <option value="">choose...</option>
                        <option value="Essence">Essence</option>
                        <option value="Diesel">Diesel</option>
                        <option value="Hybride">Hybride</option>
                        <option value="Electrique">Electrique</option>
                </select>
            </div>

            <div class="form-row">
                <label for="boite">Boite</label>
                <select name="boite" id="boite">
                        <option value="">...</option>
                        <option value="Manuelle">Manuelle</option>
                        <option value="Automatique">Automatique</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Valider</button>
            </div>
        </form>
    </div>
</div>

@endsection