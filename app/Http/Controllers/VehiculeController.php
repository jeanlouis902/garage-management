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
        $validated = $request->validate([
            'immatriculation' => 'required|string|max:255|unique:vehicules,immatriculation',
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'couleur' => 'nullable|string|max:100',
            'annee' => 'nullable|integer',
            'kilometrage' => 'nullable|integer',
            'carrosserie' => 'nullable|string|max:100',
            'energie' => 'nullable|string|max:100',
            'boite' => 'nullable|string|max:100',
        ]);

        try {
            Vehicule::create($validated);
            return redirect()->route('vehicules.index')->with('success', 'Véhicule ajouté avec succès');
        } catch (\Illuminate\Database\QueryException $e) {
            // Gestion d'une violation d'unicité résiduelle (par ex. condition de concurrence)
            if ($e->getCode() === '23000') {
                return back()->withErrors(['immatriculation' => 'Cette immatriculation existe déjà.'])->withInput();
            }
            throw $e;
        }
    }

     public function index() 
    {
        $vehicules = Vehicule::all();

      return view('listes.vehlist',  compact('vehicules'));
    }

    public function show(Vehicule $vehicule) {
        return view('details.vehdetail', compact('vehicule'));


    }

    // Formulaire d'édition
    public function edit(Vehicule $vehicule)
    {
        return view('edition.vehedit', compact('vehicule'));
    }

    // Mettre à jour un véhicule
    public function update(Request $request, Vehicule $vehicule)
    {
        $validated = $request->validate([
            'immatriculation' => "required|string|max:255|unique:vehicules,immatriculation,{$vehicule->id}",
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'couleur' => 'nullable|string|max:100',
            'annee' => 'nullable|integer',
            'kilometrage' => 'nullable|integer',
            'carrosserie' => 'nullable|string|max:100',
            'energie' => 'nullable|string|max:100',
            'boite' => 'nullable|string|max:100',
        ]);

        $vehicule->update($validated);

        return redirect()->route('vehicules.index')->with('success', 'Véhicule mis à jour avec succès');
    }

    // Supprimer un véhicule
    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        return redirect()->route('vehicules.index')->with('success', 'Véhicule supprimé');
    }
}