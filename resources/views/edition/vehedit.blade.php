@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Modifier le véhicule</h2>

        @if($errors->any())
            <div class="mb-3 text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vehicules.update', ['vehicule' => $vehicule]) }}" method="post">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label for="immatriculation">Immatriculation</label>
                <input type="text" name="immatriculation" id="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}">
                @error('immatriculation')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="marque">Marque</label>
                <input type="text" name="marque" id="marque" value="{{ old('marque', $vehicule->marque) }}">
                @error('marque')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="modele">Modèle</label>
                <input type="text" name="modele" id="modele" value="{{ old('modele', $vehicule->modele) }}">
                @error('modele')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="couleur">Couleur</label>
                <input type="text" name="couleur" id="couleur" value="{{ old('couleur', $vehicule->couleur) }}">
            </div>

            <div class="form-row">
                <label for="annee">Année</label>
                <input type="number" name="annee" id="annee" value="{{ old('annee', $vehicule->annee) }}">
            </div>

            <div class="form-row">
                <label for="kilometrage">Kilométrage</label>
                <input type="number" name="kilometrage" id="kilometrage" value="{{ old('kilometrage', $vehicule->kilometrage) }}">
            </div>

            <div class="form-row">
                <label for="carrosserie">Carrosserie</label>
                <select name="carrosserie" id="carrosserie">
                        <option value="">choose...</option>
                        <option value="Berline" {{ old('carrosserie', $vehicule->carrosserie) == 'Berline' ? 'selected' : '' }}>Berline</option>
                        <option value="Break" {{ old('carrosserie', $vehicule->carrosserie) == 'Break' ? 'selected' : '' }}>Break</option>
                        <option value="Citadine" {{ old('carrosserie', $vehicule->carrosserie) == 'Citadine' ? 'selected' : '' }}>Citadine</option>
                        <option value="Coupé" {{ old('carrosserie', $vehicule->carrosserie) == 'Coupé' ? 'selected' : '' }}>Coupé</option>
                        <option value="Cabriolet" {{ old('carrosserie', $vehicule->carrosserie) == 'Cabriolet' ? 'selected' : '' }}>Cabriolet</option>
                        <option value="SUV" {{ old('carrosserie', $vehicule->carrosserie) == 'SUV' ? 'selected' : '' }}>SUV</option>
                        <option value="Pick-up" {{ old('carrosserie', $vehicule->carrosserie) == 'Pick-up' ? 'selected' : '' }}>Pick-up</option>
                        <option value="Monospace" {{ old('carrosserie', $vehicule->carrosserie) == 'Monospace' ? 'selected' : '' }}>Monospace</option>
                        <option value="Hatchback" {{ old('carrosserie', $vehicule->carrosserie) == 'Hatchback' ? 'selected' : '' }}>Hatchback</option>
                        <option value="Utilitaire" {{ old('carrosserie', $vehicule->carrosserie) == 'Utilitaire' ? 'selected' : '' }}>Utilitaire</option>
                </select>
            </div>

            <div class="form-row">
                <label for="energie">Energie</label>
                <select name="energie" id="energie">
                        <option value="">choose...</option>
                        <option value="Essence" {{ old('energie', $vehicule->energie) == 'Essence' ? 'selected' : '' }}>Essence</option>
                        <option value="Diesel" {{ old('energie', $vehicule->energie) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="Hybride" {{ old('energie', $vehicule->energie) == 'Hybride' ? 'selected' : '' }}>Hybride</option>
                        <option value="Electrique" {{ old('energie', $vehicule->energie) == 'Electrique' ? 'selected' : '' }}>Electrique</option>
                </select>
            </div>

            <div class="form-row">
                <label for="boite">Boite</label>
                <select name="boite" id="boite">
                        <option value="">...</option>
                        <option value="Manuelle" {{ old('boite', $vehicule->boite) == 'Manuelle' ? 'selected' : '' }}>Manuelle</option>
                        <option value="Automatique" {{ old('boite', $vehicule->boite) == 'Automatique' ? 'selected' : '' }}>Automatique</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('vehicules.index') }}" class="btn">Annuler</a>
            </div>
        </form>
    </div>
</div>

@endsection
