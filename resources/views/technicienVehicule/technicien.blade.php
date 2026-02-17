

@extends('templates.layout')

@section('content')

<form action="/technicienVehicule/technicien" method="post">
    @csrf
    <div>
        <label for="nom">Nom</label>
        <input type="text" name="nom" id="nom" placeholder="votre nom">
    </div>

    <div>
        <label for="prenom">prenom</label>
        <input type="text" name="prenom" id="prenom" placeholder="votre prenom">
    </div>

    <div>
        <label for="specialite">Spécialité</label>
        <select class="form-select" name="specialite" aria-label="Default select example">
            <option selected>--</option>
            <option value="Technicien mécanicien automobile">Technicien mécanicien automobile</option>
            <option value="Technicien polyvalent">Technicien polyvalent</option>
            <option value="Technicien en carrosserie">Technicien en carrosserie</option>
            <option value="Technicien en électricité">Technicien en électricité</option>
            <option value="Technicien en pneumatique">Technicien en pneumatique</option>
        </select>
    </div>

    <button type="submit">Valider</button>
  
</form>

@endsection