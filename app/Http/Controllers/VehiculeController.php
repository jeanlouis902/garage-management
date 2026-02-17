<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    //
     public function create()
    {
        return view('technicienVehicule.vehicule');
    }

     public function store(Request $request) 
    {
        $inputs = $request->all();

        Vehicule::create([
            'immatriculation' => $inputs['immatriculation'],
            'marque' => $inputs['marque'],
            'modele' => $inputs['modele'],
            'couleur' => $inputs['couleur'],
            'annee' => $inputs['annee'],
            'kilometrage' => $inputs['kilometrage'],
            'carrosserie' => $inputs['carrosserie'],
            'energie' => $inputs['energie'],
            'boite' => $inputs['boite'],
            ]);

      return view('technicienVehicule.vehicule');
    }

     public function index() 
    {
        $vehicules = Vehicule::all();

      return view('listes.vehlist',  compact('vehicules'));
    }

    public function show(Vehicule $vehicule) {
        return view('details.vehdetail', compact('vehicule'));


    }
}