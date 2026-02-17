<?php

use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\VehiculeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/technicienVehicule/technicien', function () {
    return view('technicienVehicule.technicien');
})->name('technicien');

Route::post('/technicienVehicule/technicien', [TechnicienController::class, 'store']);

Route::get('/listes/techlist', [TechnicienController::class, 'index'])->name('techlist');

Route::get('/details/techdetail/{technicien}', [TechnicienController::class, 'show'])->name('techdetail');

Route::get('/technicienVehicule/vehicule', function () {
    return view('technicienVehicule.vehicule');
})->name('vehicule');

Route::post('/technicienVehicule/vehicule', [VehiculeController::class, 'store']);

Route::get('/listes/vehlist', [VehiculeController::class, 'index'])->name('vehlist');

Route::get('/details/vehdetail/{vehicule}', [VehiculeController::class, 'show'])->name('vehdetail');

Route::resource('technicien', TechnicienController::class);

Route::get('/edition/techedit/{technicien}', [TechnicienController::class, 'edit'])->name('techedit');

Route::get('/edition/techedit', [TechnicienController::class, 'update'])->name('technicien.update');
