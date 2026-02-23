@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Ajouter un technicien</h2>

        <form action="{{ route('techniciens.store') }}" method="post">
            @csrf
            <div class="form-row">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="votre nom" value="{{ old('nom') }}">
                @error('nom')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" placeholder="votre prénom" value="{{ old('prenom') }}">
                @error('prenom')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="specialite">Spécialité</label>
                <select name="specialite" id="specialite">
                        <option value="">-- Sélectionnez --</option>
                        <option value="Technicien mécanicien automobile">Technicien mécanicien automobile</option>
                        <option value="Technicien polyvalent">Technicien polyvalent</option>
                        <option value="Technicien en carrosserie">Technicien en carrosserie</option>
                        <option value="Technicien en électricité">Technicien en électricité</option>
                        <option value="Technicien en pneumatique">Technicien en pneumatique</option>
                </select>
                @error('specialite')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Valider</button>
            </div>
        </form>
    </div>
</div>

@endsection