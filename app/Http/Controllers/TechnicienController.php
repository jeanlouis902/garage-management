<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    //
     public function create()
    {
        return view('technicienVehicule.technicien');
    }

     public function store(Request $request) 
    {
        $inputs = $request->all();

        Technicien::create([
            'nom' => $inputs['nom'],
            'prenom' => $inputs['prenom'],
            'specialite' => $inputs['specialite'],
            ]);

      return view('technicienVehicule.technicien', compact('technicien'));
    }

    public function index() 
    {
        $techniciens = Technicien::all();

      return view('listes.techlist',  compact('techniciens'));
    }

    public function show(Technicien $technicien) {
        return view('details.techdetail', compact('technicien'));


    }

    public function edit(Technicien $technicien)
    {
        return view('edition.techedit', compact('technicien'));
    }

    public function update(Request $request, Technicien $technicien)
    {
        $inputs = $request->all();
        $technicien->update([
            'nom' => $inputs['nom'],
            'prenom' => $inputs['prenom'],
            'specialite' => $inputs['specialite'],
        ]);
        return redirect()->route('home')->with('success', 'Technicien updated successfully.');
    }

}

