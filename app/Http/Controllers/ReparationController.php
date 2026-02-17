<?php

namespace App\Http\Controllers;

use App\Models\Reparation;
use Illuminate\Http\Request;

class ReparationController extends Controller
{
    public function create()
    {
        return view('technicienVehicule.reparation');
    }

    public function store(Request $request) 
    {
        $inputs = $request->all();

        Reparation::create([
            'technicien_id' => $inputs['technicien_id'],
            'vehicule_id' => $inputs['vehicule_id'],
            'description' => $inputs['description'],
            'date_debut' => $inputs['date_debut'],
            'date_fin' => $inputs['date_fin'] ?? null,
        ]);

        return redirect()->route('replist')->with('success', 'Reparation created successfully.');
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
        return view('edition.repedit', compact('reparation'));
    }

    public function update(Request $request, Reparation $reparation)
    {
        $inputs = $request->all();
        $reparation->update([
            'technicien_id' => $inputs['technicien_id'],
            'vehicule_id' => $inputs['vehicule_id'],
            'description' => $inputs['description'],
            'date_debut' => $inputs['date_debut'],
            'date_fin' => $inputs['date_fin'] ?? null,
        ]);
        return redirect()->route('replist')->with('success', 'Reparation updated successfully.');
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect()->route('replist')->with('success', 'Reparation deleted successfully.');
    }
}
