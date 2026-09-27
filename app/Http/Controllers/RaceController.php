<?php
// app/Http/Controllers/RaceController.php

namespace App\Http\Controllers;

use App\Models\Espece;
use App\Models\Race;
use Illuminate\Http\Request;

class RaceController extends Controller
{
    /**
     * Enregistre une nouvelle race pour une espèce donnée.
     * La race est toujours créée depuis la fiche de l'espèce.
     */
    public function store(Request $request, Espece $espece)
    {
        $validated = $request->validate([
            'nom'              => 'required|string|max:100',
            'type_production'  => 'nullable|string|max:100',
            'origine'          => 'nullable|string|max:100',
            'caracteristiques' => 'nullable|string',
        ]);

        $espece->races()->create($validated);

        return redirect()->route('admin.especes.show', $espece)
                         ->with('success', "Race « {$validated['nom']} » ajoutée avec succès.");
    }

    /**
     * Supprime une race (uniquement si elle n'a aucun animal associé).
     */
    public function destroy(Espece $espece, Race $race)
    {
        if ($race->animaux()->count() > 0) {
            return back()->with('error', "Impossible de supprimer : {$race->animaux()->count()} animal(aux) utilisent cette race.");
        }

        $nom = $race->nom;
        $race->delete();

        return redirect()->route('admin.especes.show', $espece)
                         ->with('success', "Race « {$nom} » supprimée.");
    }
}
