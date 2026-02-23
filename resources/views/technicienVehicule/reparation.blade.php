@extends('templates.layout')

@section('content')

<h2>Ajouter une réparation</h2>

@if($errors->any())
    <div style="color:red">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('reparations.store') }}" method="post">
    @csrf

</form>
<form action="{{ route('reparations.store') }}" method="post">
    @csrf

    <div>
        <label for="technicien_id">Technicien</label>
        <select name="technicien_id" id="technicien_id">
            <option value="">-- Sélectionnez --</option>
            @foreach($techniciens as $t)
                <option value="{{ $t->id }}" {{ old('technicien_id') == $t->id ? 'selected' : '' }}>{{ $t->nom }} {{ $t->prenom }}</option>
            @endforeach
        </select>
        @error('technicien_id')<div style="color:red">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="vehicule_id">Véhicule</label>
        <select name="vehicule_id" id="vehicule_id">
            <option value="">-- Sélectionnez --</option>
            @foreach($vehicules as $v)
                <option value="{{ $v->id }}" {{ old('vehicule_id') == $v->id ? 'selected' : '' }}>{{ $v->marque }} - {{ $v->immatriculation }}</option>
            @endforeach
        </select>
        @error('vehicule_id')<div style="color:red">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="objet_reparation">Objet / Description</label>
        <textarea name="objet_reparation" id="objet_reparation">{{ old('objet_reparation') }}</textarea>
        @error('objet_reparation')<div style="color:red">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="date">Date</label>
        <input type="date" name="date" id="date" value="{{ old('date') }}">
        @error('date')<div style="color:red">{{ $message }}</div>@enderror
    </div>

    <div>
        <label for="duree_main_oeuvre">Durée main d'oeuvre (heures)</label>
        <input type="number" name="duree_main_oeuvre" id="duree_main_oeuvre" value="{{ old('duree_main_oeuvre') }}">
    </div>

    <button type="submit">Enregistrer</button>
</form>

@endsection
