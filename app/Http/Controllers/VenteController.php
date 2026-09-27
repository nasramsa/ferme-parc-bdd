<?php
// app/Http/Controllers/VenteController.php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Animal;
use App\Models\Produit;
use App\Models\Client;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;

class VenteController extends Controller
{
    public function index()
    {
        $ventes = Vente::with('client', 'animal', 'produit', 'user')
                       ->latest()
                       ->paginate(15);

        return view('admin.ventes.index', compact('ventes'));
    }

    public function create()
    {
        // Les animaux disponibles ou sous suivi peuvent être vendus (exclut 'vendu' et 'decede')
        $animaux  = Animal::whereIn('statut', ['disponible', 'en_soin'])->with(['espece', 'race'])->get();
        $produits = Produit::where('quantite_stock', '>', 0)->get();
        $clients  = Client::orderBy('nom')->get();

        // On passe les prix en JSON pour que le JS puisse remplir automatiquement
        // le champ prix unitaire dès que l'utilisateur sélectionne un article.
        $prixAnimaux  = $animaux->mapWithKeys(fn($a)  => [$a->id => (float) $a->prix])->toJson();
        $prixProduits = $produits->mapWithKeys(fn($p) => [$p->id => (float) $p->prix])->toJson();

        return view('admin.ventes.create', compact(
            'animaux', 'produits', 'clients', 'prixAnimaux', 'prixProduits'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'       => 'required|date',
            'type_vente' => 'required|in:animal,produit',
            'quantite'   => 'required|numeric|min:0.01',
            'acompte'    => 'nullable|numeric|min:0',
            'reliquat'   => 'nullable|numeric|min:0',
            'animal_id'  => 'required_if:type_vente,animal|nullable|exists:animals,id',
            'produit_id' => 'required_if:type_vente,produit|nullable|exists:produits,id',
            'client_id'  => 'nullable|exists:clients,id',
        ]);

        DB::transaction(function () use ($validated) {
            // Le prix est récupéré depuis le catalogue (Animal ou Produit) — jamais depuis le formulaire
            if ($validated['type_vente'] === 'animal' && ! empty($validated['animal_id'])) {
                $animal              = Animal::findOrFail($validated['animal_id']);
                $validated['prix']   = (float) $animal->prix;
                $animal->statut      = 'vendu';
                $animal->disponible_vitrine = false;
                $animal->save();
            } else {
                $produit             = Produit::findOrFail($validated['produit_id']);
                $validated['prix']   = (float) $produit->prix;
                $produit->mettreAJourStock($validated['quantite'], 'sortie');
            }

            $total = (float) ($validated['prix'] * $validated['quantite']);
            $acompte = (float) ($validated['acompte'] ?? 0);
            $validated['acompte'] = $acompte;
            // Le reliquat se calcule automatiquement : Total - Acompte
            $validated['reliquat'] = max(0, $total - $acompte);

            $vente = Vente::create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            ActivityLog::log('created', "Vente enregistrée ({$validated['type_vente']})", 'Vente', $vente->id);
        });

        return redirect()->route('admin.ventes.index')
                         ->with('success', 'Vente enregistrée avec succès.');
    }

    public function show(Vente $vente)
    {
        $vente->load('client', 'animal.espece', 'produit', 'user');

        return view('admin.ventes.show', compact('vente'));
    }

    public function edit(Vente $vente)
    {
        return view('admin.ventes.edit', compact('vente'));
    }

    public function update(Request $request, Vente $vente)
    {
        // Seuls l'acompte (et le reliquat automatique) peuvent être ajustés après coup
        $validated = $request->validate([
            'acompte'  => 'required|numeric|min:0',
        ]);

        $total = $vente->calculerTotal();
        $acompte = (float) $validated['acompte'];
        $reliquat = max(0, $total - $acompte);

        $vente->update([
            'acompte' => $acompte,
            'reliquat' => $reliquat,
        ]);

        ActivityLog::log('updated', "Vente modifiée (acompte: {$acompte}, reliquat: {$reliquat})", 'Vente', $vente->id);

        return redirect()->route('admin.ventes.show', $vente)
                         ->with('success', 'Vente mise à jour.');
    }

    public function destroy(Vente $vente)
    {
        $venteId = $vente->id;
        $vente->delete();

        ActivityLog::log('deleted', "Vente supprimée", 'Vente', $venteId);

        return redirect()->route('admin.ventes.index')
                         ->with('success', 'Vente supprimée.');
    }

    /**
     * Génère et télécharge la facture PDF de la vente,
     * reproduisant fidèlement le modèle "Ferme BDD".
     */
    public function exportFacturePdf(Vente $vente)
    {
        $vente->load('client', 'animal.espece.categorie', 'produit', 'user');

        $logoPath = public_path('images/bdd.jpg');
        if (!file_exists($logoPath)) {
            $logoPath = public_path('logo.jpg');
        }
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('admin.ventes.facture-pdf', compact('vente', 'logoBase64'))
                  ->setPaper('a4', 'portrait')
                  ->setOption('isRemoteEnabled', false)
                  ->setOption('isHtml5ParserEnabled', true)
                  ->setOption('isFontSubsettingEnabled', true);

        $numero = $vente->numeroFacture();

        return $pdf->download("facture-{$numero}.pdf");
    }
    }
}