<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use App\Models\Technicien;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    public function create()
    {
        $techniciens = Technicien::all();
        $vehicules = Vehicule::all();
        return view('technicienVehicule.reparation', compact('techniciens', 'vehicules'));
    }

    public function store(Request $request) 
    {
        $validated = $request->validate([
            'technicien_id' => 'required|exists:techniciens,id',
            'vehicule_id' => 'required|exists:vehicules,id',
            'objet_reparation' => 'required|string',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer',
        ]);

        Reparation::create($validated);

        return redirect()->route('reparations.index')->with('success', 'Réparation créée avec succès.');
    }

    public function index() 
    {
        $reparations = Reparation::all();

        return view('listes.replist', compact('reparations'));
    }

    public function show(Reparation $reparation) 
    {
        return view('details.repdetail', compact('reparation'));
    }

    public function edit(Reparation $reparation)
    {
        $techniciens = Technicien::all();
        $vehicules = Vehicule::all();
        return view('edition.repedit', compact('reparation', 'techniciens', 'vehicules'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        $validated = $request->validate([
            'technicien_id' => 'required|exists:techniciens,id',
            'vehicule_id' => 'required|exists:vehicules,id',
            'objet_reparation' => 'required|string',
            'date' => 'required|date',
            'duree_main_oeuvre' => 'nullable|integer',
        ]);

        $reparation->update($validated);
        return redirect()->route('reparations.index')->with('success', 'Réparation mise à jour avec succès.');
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect()->route('reparations.index')->with('success', 'Reparation deleted successfully.');
    }
}
