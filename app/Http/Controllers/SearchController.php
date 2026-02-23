<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Models\Technicien;
use App\Models\Reparation;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $vehicules = [];
        $techniciens = [];
        $reparations = [];

        if (!empty($query)) {
            // Recherche dans les véhicules
            $vehicules = Vehicule::where('marque', 'like', "%$query%")
                ->orWhere('modele', 'like', "%$query%")
                ->orWhere('immatriculation', 'like', "%$query%")
                ->get();

            // Recherche dans les techniciens
            $techniciens = Technicien::where('nom', 'like', "%$query%")
                ->orWhere('prenom', 'like', "%$query%")
                ->get();

            // Recherche dans les réparations
            $reparations = Reparation::where('objet_reparation', 'like', "%$query%")
                ->get();
        }

        return view('search.results', [
            'query' => $query,
            'vehicules' => $vehicules,
            'techniciens' => $techniciens,
            'reparations' => $reparations
        ]);
    }
}
