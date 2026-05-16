<?php
// app/Http/Controllers/OrdreMissionController.php

namespace App\Http\Controllers;

use App\Models\OrdreMission;
use App\Models\Demande;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\Request;

class OrdreMissionController extends Controller
{
    public function index()
    {
        $missions = OrdreMission::with('responsable', 'animal', 'demande')
                                ->orderBy('date_prevue')
                                ->paginate(15);

        return view('admin.missions.index', compact('missions'));
    }

    public function create(Request $request)
    {
        $admins    = User::role('admin')->get();
        $animaux   = Animal::where('statut', 'disponible')->with('espece')->get();
        // Pré-sélectionne la demande d'origine si on vient de la fiche demande
        $demandes  = Demande::where('statut', '!=', 'cloturee')->with('client')->get();
        $demandeId = $request->get('demande_id');

        return view('admin.missions.create', compact('admins', 'animaux', 'demandes', 'demandeId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'           => 'required|in:livraison_animal,recuperation_aeroport,deplacement_admin,autre',
            'date_prevue'    => 'required|date',
            'lieu_depart'    => 'nullable|string|max:200',
            'destination'    => 'required|string|max:200',
            'notes'          => 'nullable|string',
            'responsable_id' => 'required|exists:users,id',
            'animal_id'      => 'nullable|exists:animals,id',
            'demande_id'     => 'nullable|exists:demandes,id',
        ]);

        OrdreMission::create($validated);

        return redirect()->route('admin.missions.index')
                         ->with('success', 'Ordre de mission créé.');
    }

    public function show(OrdreMission $mission)
    {
        $mission->load('responsable', 'animal.espece', 'demande.client');

        return view('admin.missions.show', compact('mission'));
    }

    public function edit(OrdreMission $mission)
    {
        $admins  = User::role('admin')->get();
        $animaux = Animal::with('espece')->get();

        return view('admin.missions.edit', compact('mission', 'admins', 'animaux'));
    }

    public function update(Request $request, OrdreMission $mission)
    {
        $validated = $request->validate([
            'date_prevue' => 'required|date',
            'destination' => 'required|string|max:200',
            'notes'       => 'nullable|string',
            'statut'      => 'required|in:planifie,en_cours,effectue,annule',
        ]);

        $mission->update($validated);

        return redirect()->route('admin.missions.show', $mission)
                         ->with('success', 'Mission mise à jour.');
    }

    public function destroy(OrdreMission $mission)
    {
        $mission->delete();

        return redirect()->route('admin.missions.index')
                         ->with('success', 'Mission supprimée.');
    }

    public function marquerEffectue(OrdreMission $mission)
    {
        $mission->marquerEffectue();

        return back()->with('success', 'Mission marquée comme effectuée.');
    }
}