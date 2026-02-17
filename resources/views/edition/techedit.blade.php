@extends('templates.layout')


@section('content')
    <h1>Edit Technicien ✏️</h1>

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('technicien.update', $technicien) }}" method="POST">
        @csrf
        @method('PUT')
        @include('edition.formt', ['technicien' => $technicien, 'buttonText' => 'Update Technicien'])

    </form>

    <p><a href="{{ route('techlist') }}">Back to Tasks</a></p>

@endsection