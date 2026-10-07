<?php
// app/Http/Controllers/VitrineController.php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Categorie;
use App\Models\Faq;
use App\Models\Galerie;
use Illuminate\Http\Request;

class VitrineController extends Controller
{
    // Page d'accueil publique
    public function accueil()
    {
        // Affiche quelques animaux en vedette sur la vitrine, en groupant les lots (#1, #2...)
        $animauxEnVedette = Animal::where('disponible_vitrine', true)
                                   ->where('statut', 'disponible')
                                   ->whereIn('id', function($q) {
                                       $q->selectRaw('MIN(id)')
                                         ->from((new Animal)->getTable())
                                         ->where('disponible_vitrine', true)
                                         ->where('statut', 'disponible')
                                         ->groupByRaw("COALESCE(NULLIF(SUBSTRING_INDEX(nom, ' #', 1), ''), CONCAT('espece_', espece_id)), espece_id");
                                   })
                                   ->with([
                                        'espece',
                                        'medias' => fn($q) => $q->where('type', 'photo')
                                                                ->where('est_principale', true)
                                   ])
                                   ->take(6)
                                   ->get();

        $categories = Categorie::withCount(['animaux' => fn($q) =>
            $q->where('disponible_vitrine', true)->where('statut', 'disponible')
        ])->get();

        // Photos de galerie pour la section Notre Ferme
        $galeries = Galerie::where('active', true)
                           ->inRandomOrder()
                           ->take(6)
                           ->get();

        return view('vitrine.accueil', compact('animauxEnVedette', 'categories', 'galeries'));
    }

    // Catalogue public des animaux disponibles
    public function animaux(Request $request)
    {
        $query = Animal::where('disponible_vitrine', true)
                       ->where('statut', 'disponible')
                       ->whereIn('id', function($q) {
                           $q->selectRaw('MIN(id)')
                             ->from((new Animal)->getTable())
                             ->where('disponible_vitrine', true)
                             ->where('statut', 'disponible')
                             ->groupByRaw("COALESCE(NULLIF(SUBSTRING_INDEX(nom, ' #', 1), ''), CONCAT('espece_', espece_id)), espece_id");
                       })
                       ->with([
                        'espece',
                        'race',
                        'medias' => fn($q) => $q->where('type', 'photo')
                                                ->where('est_principale', true)
                       ]);

        if ($request->filled('categorie')) {
            $query->where('categorie_id', $request->categorie);
        }

        $animaux    = $query->paginate(12);
        $categories = Categorie::all();

        return view('vitrine.animaux', compact('animaux', 'categories'));
    }

    // Fiche publique d'un animal
    public function showAnimal(Animal $animal)
    {
        // Vérifie que l'animal est bien public
        abort_unless($animal->disponible_vitrine, 404);

        $animal->load([
            'espece.categorie',
            'race',
            'medias' => fn($q) => $q->where('type', 'photo')
                                    ->orWhere('type', 'video')
        ]);

        return view('vitrine.animal', compact('animal'));
    }

    // Page contact publique
    public function contact()
    {
        return view('vitrine.contact');
    }

    // Traite le formulaire de contact
    public function envoyerContact(Request $request)
    {
        $validated = $request->validate([
            'nom'     => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        // TODO: Implémenter système de contact (mail ou WhatsApp)
        // Mail::to('contact@ferme-bdd.com')->send(new ContactRecu($validated));
        // Mail::to($validated['email'])->send(new ConfirmationContact());

        return back()->with('success', 'Message envoyé avec succès. Nous vous répondrons sous 48h.');
    }

    // Page FAQ publique groupée par catégorie
    public function faq()
    {
        $faqs = Faq::actives()->get()->groupBy('categorie');
        return view('vitrine.faq', compact('faqs'));
    }
}