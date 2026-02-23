<?php

use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ReparationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route de recherche
Route::get('/search', [SearchController::class, 'index'])->name('search');

// Routes Resource pour les techniciens
Route::resource('techniciens', TechnicienController::class);

// Routes Resource pour les véhicules
Route::resource('vehicules', VehiculeController::class);

// Routes Resource pour les réparations
Route::resource('reparations', ReparationController::class);
