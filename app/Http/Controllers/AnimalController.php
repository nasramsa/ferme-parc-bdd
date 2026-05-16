<?php
// app/Http/Controllers/AnimalController.php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Categorie;
use App\Models\Espece;
use App\Models\Race;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        // with() charge les relations en une seule requête — évite le problème N+1
        $query = Animal::with('espece', 'race', 'categorie');

        // Filtres dynamiques
        if ($request->filled('categorie')) {
            $query->where('categorie_id', $request->categorie);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('espece', fn($q) => $q->where('nom', 'like', "%{$search}%"))
                  ->orWhere('nom', 'like', "%{$search}%");
        }

        $animaux    = $query->latest()->paginate(15);
        $categories = Categorie::all();

        return view('admin.animaux.index', compact('animaux', 'categories'));
    }

    public function create()
    {
        // Charge les espèces groupées par catégorie pour les selects dépendants
        $categories = Categorie::with('especes.races')->get();
        $especes    = Espece::with('races')->get();

        return view('admin.animaux.create', compact('categories', 'especes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'                => 'nullable|string|max:100',
            'espece_id'          => 'required|exists:especes,id',
            'race_id'            => 'nullable|exists:races,id',
            'categorie_id'       => 'required|exists:categories,id',
            'sexe'               => 'required|in:male,femelle,inconnu',
            'date_entree'        => 'required|date',
            'pays_origine'       => 'nullable|string|max:100',
            'disponible_vitrine' => 'boolean',
        ]);

        // Statut par défaut à la création : disponible
        $validated['statut'] = 'disponible';

        Animal::create($validated);

        return redirect()->route('admin.animaux.index')
                         ->with('success', 'Animal ajouté avec succès.');
    }

    public function show(Animal $animal)
    {
        // Charge toutes les relations utiles pour la fiche complète
        $animal->load('soins.user', 'espece.categorie', 'race', 'vente.client', 'medias');

        return view('admin.animaux.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $categories = Categorie::with('especes.races')->get();
        $especes    = Espece::with('races')->get();

        return view('admin.animaux.edit', compact('animal', 'categories', 'especes'));
    }

    public function update(Request $request, Animal $animal)
    {
        $validated = $request->validate([
            'nom'                => 'nullable|string|max:100',
            'espece_id'          => 'required|exists:especes,id',
            'race_id'            => 'nullable|exists:races,id',
            'categorie_id'       => 'required|exists:categories,id',
            'sexe'               => 'required|in:male,femelle,inconnu',
            'date_entree'        => 'required|date',
            'pays_origine'       => 'nullable|string|max:100',
            'disponible_vitrine' => 'boolean',
        ]);

        $animal->update($validated);

        return redirect()->route('admin.animaux.show', $animal)
                         ->with('success', 'Fiche mise à jour.');
    }

    public function destroy(Animal $animal)
    {
        $animal->delete();

        return redirect()->route('admin.animaux.index')
                         ->with('success', 'Animal supprimé.');
    }

    // Met à jour le statut d'un animal (vendu, en_soin, decede, sur_commande)
    public function updateStatut(Request $request, Animal $animal)
    {
        $request->validate([
            'statut' => 'required|in:disponible,vendu,en_soin,decede,sur_commande',
        ]);

        $animal->setStatut($request->statut);

        return back()->with('success', 'Statut mis à jour.');
    }

    // Active ou désactive la visibilité sur la vitrine publique
    public function toggleVitrine(Animal $animal)
    {
        if ($animal->disponible_vitrine) {
            $animal->retirerDeLaVitrine();
            $message = 'Animal retiré de la vitrine.';
        } else {
            $animal->publierSurVitrine();
            $message = 'Animal publié sur la vitrine.';
        }

        return back()->with('success', $message);
    }

    // Génère et télécharge la fiche PDF de l'animal
    public function exportPdf(Animal $animal)
    {
        $animal->load('soins.user', 'espece.categorie', 'race', 'medias');

        $pdf = Pdf::loadView('admin.animaux.fiche-pdf', compact('animal'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download("fiche-animal-{$animal->id}.pdf");
    }
}