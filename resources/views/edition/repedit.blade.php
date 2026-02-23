@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Modifier la réparation</h2>

        @if($errors->any())
            <div class="mb-3 text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('reparations.update', ['reparation' => $reparation]) }}" method="post">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label for="technicien_id">Technicien</label>
                <select name="technicien_id" id="technicien_id">
                        <option value="">-- Sélectionnez --</option>
                        @foreach($techniciens as $t)
                                <option value="{{ $t->id }}" {{ old('technicien_id', $reparation->technicien_id) == $t->id ? 'selected' : '' }}>{{ $t->nom }} {{ $t->prenom }}</option>
                        @endforeach
                </select>
                @error('technicien_id')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="vehicule_id">Véhicule</label>
                <select name="vehicule_id" id="vehicule_id">
                        <option value="">-- Sélectionnez --</option>
                        @foreach($vehicules as $v)
                                <option value="{{ $v->id }}" {{ old('vehicule_id', $reparation->vehicule_id) == $v->id ? 'selected' : '' }}>{{ $v->marque }} - {{ $v->immatriculation }}</option>
                        @endforeach
                </select>
                @error('vehicule_id')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="objet_reparation">Objet / Description</label>
                <textarea name="objet_reparation" id="objet_reparation">{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
                @error('objet_reparation')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" value="{{ old('date', $reparation->date) }}">
                @error('date')<div class="text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="form-row">
                <label for="duree_main_oeuvre">Durée main d'oeuvre (heures)</label>
                <input type="number" name="duree_main_oeuvre" id="duree_main_oeuvre" value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}">
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('reparations.index') }}" class="btn">Annuler</a>
            </div>
        </form>
    </div>
</div>

@endsection
