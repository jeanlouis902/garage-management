@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-semibold">Liste des véhicules</h2>
            <a href="{{ route('vehicules.create') }}" class="btn btn-primary">➕ Ajouter un véhicule</a>
        </div>

        @if(session('success'))
            <div class="mb-3 text-success">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left text-sm text-muted px-3 py-2">Marque</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Modèle</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Immatriculation</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicules as $veh)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $veh->marque }}</td>
                            <td class="px-3 py-3">{{ $veh->modele }}</td>
                            <td class="px-3 py-3">{{ $veh->immatriculation }}</td>
                            <td class="px-3 py-3">
                                <a href="{{ route('vehicules.show', ['vehicule' => $veh]) }}" class="btn btn-secondary mr-2">Voir</a>
                                <a href="{{ route('vehicules.edit', ['vehicule' => $veh]) }}" class="btn">Modifier</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3 py-3">Aucun véhicule enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
