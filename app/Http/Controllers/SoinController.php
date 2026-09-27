<?php
// app/Http/Controllers/SoinController.php

namespace App\Http\Controllers;

use App\Models\Soin;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class SoinController extends Controller
{
    public function index()
    {
        $soins = Soin::with('animal', 'user')->latest()->paginate(15);

        return view('admin.soins.index', compact('soins'));
    }

    public function create(Request $request)
    {
    // Pré-sélectionne l'animal si on vient de sa fiche
    $animaux           = Animal::orderBy('nom')->get();
    $animalSelectionne = $request->get('animal_id');
    $soins             = Soin::with(['animal.espece', 'user'])
                             ->latest('date')
                             ->get();

    return view('admin.soins.create', compact('animaux', 'animalSelectionne', 'soins'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'animal_id'        => 'required|exists:animals,id',
            'date'             => 'required|date',
            'type_intervention'=> 'required|in:consultation,vaccination,traitement_medical,chirurgie,autre',
            'produit_utilise'  => 'nullable|string|max:200',
            'observations'     => 'nullable|string',
        ]);

        // L'utilisateur connecté est automatiquement enregistré comme auteur du soin
        $soin = Soin::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        $animal = Animal::find($validated['animal_id']);
        if ($animal && in_array($validated['type_intervention'], ['chirurgie', 'traitement_medical'])) {
            $animal->update(['statut' => 'en_soin']);
        }

        ActivityLog::log('created', "Soin ajouté : {$validated['type_intervention']} pour {$animal->nom}", 'Soin', $soin->id);

        return redirect()->route('admin.soins.index')
                         ->with('success', 'Soin enregistré.');
    }

    public function show(Soin $soin)
    {
        $soin->load('animal', 'user');

        return view('admin.soins.show', compact('soin'));
    }

    public function edit(Soin $soin)
    {
        $animaux = Animal::orderBy('nom')->get();

        return view('admin.soins.edit', compact('soin', 'animaux'));
    }

    public function update(Request $request, Soin $soin)
    {
        $validated = $request->validate([
            'date'              => 'required|date',
            'type_intervention' => 'required|in:consultation,vaccination,traitement_medical,chirurgie,autre',
            'produit_utilise'   => 'nullable|string|max:200',
            'observations'      => 'nullable|string',
        ]);

        $soin->update($validated);

        ActivityLog::log('updated', "Soin modifié : {$validated['type_intervention']} pour {$soin->animal->nom}", 'Soin', $soin->id);

        return redirect()->route('admin.soins.show', $soin)
                         ->with('success', 'Soin mis à jour.');
    }

    public function destroy(Soin $soin)
    {
        $soinId = $soin->id;
        $nomAnimal = $soin->animal->nom;
        $type = $soin->type_intervention;
        $soin->delete();

        ActivityLog::log('deleted', "Soin supprimé : {$type} pour {$nomAnimal}", 'Soin', $soinId);

        return redirect()->route('admin.soins.index')
                         ->with('success', 'Soin supprimé.');
    }
}