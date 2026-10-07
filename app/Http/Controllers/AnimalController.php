<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\ActivityLog;
use App\Models\Categorie;
use App\Models\Espece;
use App\Models\Media;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with('espece', 'race', 'categorie', 'medias');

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
                  ->orWhereHas('espece', fn($q2) =>
                      $q2->where('nom', 'like', "%{$search}%")
                  );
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
            'nom'                =>'nullable|string|max:100',
            'espece_id'          =>'required|exists:especes,id',
            'race_id'            =>'nullable|exists:races,id',
            'categorie_id'       =>'required|exists:categories,id',
            'sexe'               =>'required|in:male,femelle,inconnu',
            'date_entree'        =>'required|date',
            'pays_origine'       =>'nullable|string|max:100',
            'prix'               =>'nullable|numeric|min:0',
            'nombre'             =>'nullable|integer|min:1|max:50',
            'photo'              =>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $nombre = (int) ($validated['nombre'] ?? 1);
        unset($validated['nombre']);

        $validated['statut']             = 'disponible';
        $validated['disponible_vitrine'] = $request->has('disponible_vitrine');

        // Stocke la photo une seule fois (commune au lot)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('animaux', 'public');
        }

        $nomBase = $validated['nom'] ?? null;
        $espece  = \App\Models\Espece::find($validated['espece_id']);

        for ($i = 1; $i <= $nombre; $i++) {
            // Si plusieurs individus, suffixe automatique : Brahmane #1, #2...
            if ($nombre > 1) {
                $validated['nom'] = ($nomBase ? $nomBase : ($espece->nom ?? 'Animal')) . ' #' . $i;
            }

            $animal = Animal::create($validated);

            if ($photoPath) {
                Media::create([
                    'type'           => 'photo',
                    'path'           => $photoPath,
                    'entite_type'    => Animal::class,
                    'entite_id'      => $animal->id,
                    'est_principale' => true,
                ]);
            }
        }

        $msg = $nombre > 1
            ? "{$nombre} animaux ajoutés avec succès."
            : "Animal ajouté avec succès.";

        ActivityLog::log('created', $msg, 'Animal', null);

        return redirect()->route('admin.animaux.index')
                         ->with('success', $msg);
    }

    public function show(Animal $animal)
    {
        try {
            $animal->load([
                'soins.user',
                'espece',
                'race',
                'categorie',
                'medias'
            ]);
            return view('admin.animaux.show', compact('animal'));
        } catch (\Exception $e) {
            return redirect()->route('admin.animaux.index')
                           ->with('error', 'Erreur lors du chargement de l\'animal: ' . $e->getMessage());
        }
    }

    public function edit(Animal $animal)
    {
        try {
            $animal->load('espece', 'race', 'categorie', 'medias');
            $categories = Categorie::with('animaux')->get();
            $especes    = Espece::with('races', 'categorie')->get();
            return view('admin.animaux.edit', compact('animal', 'categories', 'especes'));
        } catch (\Exception $e) {
            return redirect()->route('admin.animaux.index')
                           ->with('error', 'Erreur lors du chargement du formulaire: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Animal $animal)
    {
        $validated = $request->validate([
            'nom'          =>'nullable|string|max:100',
            'espece_id'    =>'required|exists:especes,id',
            'race_id'      =>'nullable|exists:races,id',
            'categorie_id' =>'required|exists:categories,id',
            'sexe'         =>'required|in:male,femelle,inconnu',
            'date_entree'  =>'required|date',
            'pays_origine' =>'nullable|string|max:100',
            'prix'         =>'nullable|numeric|min:0',  // Prix catalogue fixe en FCFA
            'photo'        =>'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $validated['disponible_vitrine'] = $request->has('disponible_vitrine');
        $animal->update($validated);

        if ($request->hasFile('photo')) {
            $ancienne = $animal->medias()
                               ->where('est_principale', true)
                               ->first();
            if ($ancienne) {
                Storage::disk('public')->delete($ancienne->path);
                $ancienne->delete();
            }
            $path = $request->file('photo')->store('animaux', 'public');
            Media::create([
                'type'           => 'photo',
                'path'           => $path,
                'entite_type'    => Animal::class,
                'entite_id'      => $animal->id,
                'est_principale' => true,
            ]);
        }

        $nomAnimal = $animal->nom ?? $animal->espece->nom;
        ActivityLog::log(
            'updated',
            "Animal mis à jour: {$nomAnimal}",
            'Animal',
            $animal->id
        );

        return redirect()->route('admin.animaux.show', $animal->id)
                         ->with('success', 'Animal mis à jour.');
    }

    public function destroy(Animal $animal)
    {
        try {
            $nomAnimal = $animal->nom ?? ($animal->espece?->nom ?? 'Animal');
            
            // Supprime les fichiers media du storage
            foreach ($animal->medias as $media) {
                try {
                    // Vérifie si d'autres animaux partagent le même fichier (lot créé en batch)
                    $sharedCount = Media::where('path', $media->path)
                                        ->where('id', '!=', $media->id)
                                        ->count();
                    // Ne supprime le fichier physique que s'il n'est plus référencé ailleurs
                    if ($sharedCount === 0) {
                        Storage::disk('public')->delete($media->path);
                    }
                } catch (\Exception $e) {
                    \Log::warning("Impossible de supprimer le fichier {$media->path}: " . $e->getMessage());
                }
                $media->delete();
            }
            
            // Supprime l'animal (les soins seront supprimés en cascade, les ventes auront animal_id = null)
            $animal->delete();

            ActivityLog::log(
                'deleted',
                "Animal supprimé: {$nomAnimal}",
                'Animal',
                $animal->id
            );

            return redirect()->route('admin.animaux.index')
                             ->with('success', 'Animal supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->route('admin.animaux.index')
                             ->with('error', 'Erreur lors de la suppression de l\'animal: ' . $e->getMessage());
        }
    }

    public function updateStatut(Request $request, Animal $animal)
    {
        $request->validate([
            'statut' => 'required|in:disponible,vendu,en_soin,decede,sur_commande',
        ]);
        $ancienStatut = $animal->statut;
        $animal->update(['statut' => $request->statut]);

        ActivityLog::log(
            'updated',
            "Statut animal changé: {$ancienStatut} → {$request->statut}",
            'Animal',
            $animal->id
        );

        return back()->with('success', 'Statut mis à jour.');
    }

    public function toggleVitrine(Animal $animal)
    {
        $ancien = $animal->disponible_vitrine;
        $animal->update(['disponible_vitrine' => !$animal->disponible_vitrine]);
        $msg = $animal->disponible_vitrine ? 'Publié sur la vitrine.' : 'Retiré de la vitrine.';

        ActivityLog::log(
            'updated',
            $animal->disponible_vitrine ? 'Animal publié sur la vitrine' : 'Animal retiré de la vitrine',
            'Animal',
            $animal->id
        );

        return back()->with('success', $msg);
    }

    public function exportPdf(Animal $animal)
    {
        $animal->load('soins.user', 'espece.categorie', 'race', 'medias');
        $pdf = Pdf::loadView('admin.animaux.fiche-pdf', compact('animal'))
                  ->setPaper('a4', 'portrait');
        return $pdf->download("fiche-animal-{$animal->id}.pdf");
    }
}