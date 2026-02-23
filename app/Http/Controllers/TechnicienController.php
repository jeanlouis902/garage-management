<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;

class TechnicienController extends Controller
{
    // Affiche le formulaire de création
    public function create()
    {
        return view('technicienVehicule.technicien');
    }

    // Enregistre un nouveau technicien
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
        ]);

        $technicien = Technicien::create([
            'nom' => $request->nom,   // correction ici
            'prenom' => $request->prenom,
            'specialite' => $request->specialite,
        ]);

        return redirect()->route('techniciens.index')
                         ->with('success', 'Technicien ajouté avec succès');
    }

    // Liste tous les techniciens
    public function index() 
    {
        $techniciens = Technicien::all();
        return view('listes.techlist', compact('techniciens'));
    }

    // Affiche les détails d’un technicien
    public function show(Technicien $technicien) {
        return view('details.techdetail', compact('technicien'));
    }

    // Formulaire d’édition
    public function edit(Technicien $technicien)
    {
        return view('edition.techedit', compact('technicien'));
    }

    // Met à jour un technicien
    public function update(Request $request, Technicien $technicien)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'required|string|max:255',
        ]);

        $technicien->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'specialite' => $request->specialite,
        ]);

        return redirect()->route('techniciens.index')
                        ->with('success', 'Technicien mis à jour avec succès.');
    }

}
