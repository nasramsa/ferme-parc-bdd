<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Categorie;
use App\Models\Espece;
use App\Models\Race;
use App\Models\Media;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with('espece', 'race', 'categorie');

        if ($request->filled('categorie')) {
            $query->where('categorie_id', $request->categorie);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhereHas('espece', fn($q) => $q->where('nom', 'like', "%{$search}%"));
            });
        }

        $animaux    = $query->latest()->paginate(15);
        $categories = Categorie::all();

        return view('admin.animaux.index', compact('animaux', 'categories'));
    }

    public function create()
    {
        $categories = Categorie::all();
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
            'disponible_vitrine' => 'nullable|boolean',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['statut']             = 'disponible';
        $validated['disponible_vitrine'] = $request->has('disponible_vitrine');

        $animal = Animal::create($validated);

        // Upload photo principale si fournie
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('animaux', 'public');
            $animal->medias()->create([
                'type'           => 'photo',
                'path'           => $path,
                'entite_type'    => Animal::class,
                'entite_id'      => $animal->id,
                'est_principale' => true,
            ]);
        }

        return redirect()->route('admin.animaux.index')
                         ->with('success', 'Animal ajouté avec succès.');
    }

    public function show(Animal $animal)
    {
        $animal->load([
            'soins.user',
            'espece.categorie',
            'race',
            'vente.client',
            'medias'
        ]);
        return view('admin.animaux.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $animal->load('espece', 'race', 'categorie');
        $categories = Categorie::all();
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
            'disponible_vitrine' => 'nullable|boolean',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['disponible_vitrine'] = $request->has('disponible_vitrine');

        $animal->update($validated);

        // Nouvelle photo principale
        if ($request->hasFile('photo')) {
            // Supprime l'ancienne photo principale
            $ancienne = $animal->medias()
                               ->where('est_principale', true)
                               ->first();
            if ($ancienne) {
                Storage::disk('public')->delete($ancienne->path);
                $ancienne->delete();
            }

            $path = $request->file('photo')->store('animaux', 'public');
            $animal->medias()->create([
                'type'           => 'photo',
                'path'           => $path,
                'entite_type'    => Animal::class,
                'entite_id'      => $animal->id,
                'est_principale' => true,
            ]);
        }

        return redirect()->route('admin.animaux.show', $animal)
                         ->with('success', 'Animal mis à jour.');
    }

    public function destroy(Animal $animal)
    {
        // Supprime les médias liés
        foreach ($animal->medias as $media) {
            if (!str_starts_with($media->path, 'http')) {
                Storage::disk('public')->delete($media->path);
            }
            $media->delete();
        }

        $animal->delete();

        return redirect()->route('admin.animaux.index')
                         ->with('success', 'Animal supprimé.');
    }

    public function updateStatut(Request $request, Animal $animal)
    {
        $request->validate([
            'statut' => 'required|in:disponible,vendu,en_soin,decede,sur_commande',
        ]);

        $animal->setStatut($request->statut);

        return back()->with('success', 'Statut mis à jour.');
    }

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

    public function exportPdf(Animal $animal)
    {
        $animal->load('soins.user', 'espece.categorie', 'race', 'medias');
        $pdf = Pdf::loadView('admin.animaux.fiche-pdf', compact('animal'))
                  ->setPaper('a4', 'portrait');
        return $pdf->download("fiche-animal-{$animal->id}.pdf");
    }
}