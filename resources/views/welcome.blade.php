@extends('templates.layout')

@section('content')

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <h1 class="mb-4">Bienvenue sur LUC Garage</h1>
            
            @if(Auth::check())
                <p class="lead">Connecté en tant que <strong>{{ Auth::user()->name }}</strong></p>
                <div class="mt-4">
                    <a href="{{ route('vehicules.index') }}" class="btn btn-primary btn-lg mr-2">
                        <i class="fas fa-car"></i> Véhicules
                    </a>
                    <a href="{{ route('techniciens.index') }}" class="btn btn-success btn-lg mr-2">
                        <i class="fas fa-tools"></i> Techniciens
                    </a>
                    <a href="{{ route('reparations.index') }}" class="btn btn-warning btn-lg">
                        <i class="fas fa-wrench"></i> Réparations
                    </a>
                </div>
            @else
                <p class="lead">Gérez efficacement vos véhicules et réparations</p>
                <div class="mt-4">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg mr-2">
                        <i class="fas fa-sign-in-alt"></i> Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-user-plus"></i> S'inscrire
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
