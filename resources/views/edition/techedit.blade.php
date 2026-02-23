@extends('templates.layout')

@section('content')

<div class="container">
    <div class="card">
        <h2 class="text-xl font-semibold mb-3">Modifier le technicien</h2>

        @if($errors->any())
            <div class="mb-3 text-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('techniciens.update', $technicien) }}" method="POST">
            @csrf
            @method('PUT')
            @include('edition.formt', ['technicien' => $technicien, 'buttonText' => 'Mettre à jour'])
        </form>

        <div class="mt-4">
            <a href="{{ route('techniciens.index') }}" class="btn">Retour à la liste</a>
        </div>
    </div>
</div>

@endsection