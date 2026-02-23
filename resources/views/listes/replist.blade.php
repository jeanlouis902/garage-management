@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xl font-semibold">Liste des réparations</h2>
            <a href="{{ route('reparations.create') }}" class="btn btn-primary">➕ Ajouter une réparation</a>
        </div>

        @if(session('success'))
            <div class="mb-3 text-success">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr>
                        <th class="text-left text-sm text-muted px-3 py-2">Technicien</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Véhicule</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Objet</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Date</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Durée (h)</th>
                        <th class="text-left text-sm text-muted px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reparations as $rep)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">{{ $rep->technicien_id }}</td>
                            <td class="px-3 py-3">{{ $rep->vehicule_id }}</td>
                            <td class="px-3 py-3">{{ $rep->objet_reparation }}</td>
                            <td class="px-3 py-3">{{ $rep->date }}</td>
                            <td class="px-3 py-3">{{ $rep->duree_main_oeuvre }}</td>
                            <td class="px-3 py-3">
                                <a href="{{ route('reparations.show', ['reparation' => $rep]) }}" class="btn btn-secondary mr-2">Voir</a>
                                <a href="{{ route('reparations.edit', ['reparation' => $rep]) }}" class="btn">Modifier</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-3">Aucune réparation.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
