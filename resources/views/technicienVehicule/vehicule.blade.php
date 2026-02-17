@extends('templates.layout')

@section('content')

<form action="/technicienVehicule/vehicule" method="post">
    @csrf
    <div>
        <label for="immatriculation">Immatriculation</label>
        <input type="text" name="immatriculation" id="immatriculation" placeholder="immatriculation">
    </div>

    <div>
        <label for="marque">Marque</label>
        <input type="text" name="marque" id="marque" placeholder="marque du vehicule">
    </div>

    <div>
        <label for="modele">Modele</label>
        <input type="text" name="modele" id="modele" placeholder="modele">
    </div>

    <div>
        <label for="couleur">Couleur</label>
        <input type="text" name="couleur" id="couleur" placeholder="couleur du vehicule">
    </div>

    <div>
        <label for="">Année</label>
        <input type="text" name="annee" id="annee" placeholder="annee">
    </div>

    <div>
        <label for="kilometrage">Kilométrage</label>
        <input type="text" name="kilometrage" id="kilometrage" placeholder="Km">
    </div>

    <div>
        <label for="carrosserie">Carrosserie</label>
        <select name="carrosserie" class="form-select" id="carrosserie" aria-label="Default select example">
            <option selected>choose...</option>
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

    <div>
        <label for="energie">Energie :</label>
        <select class="form-select" name="energie" aria-label="Default select example">
            <option selected>choose...</option>
            <option value="Essence">Essence</option>
            <option value="Diesel">Diesel</option>
            <option value="Hybride">Hybride</option>
            <option value="Electrique">Electrique</option>
        </select>
    </div>

    <div>
        <label for="boite">Boite</label>
        <select class="form-select" name="boite" aria-label="Default select example">
            <option selected>...</option>
            <option value="Manuelle">Manuelle</option>
            <option value="Automatique">Automatique</option>
        </select>
    </div>

   

    <button type="submit">Valider</button>

   
</form>
@endsection