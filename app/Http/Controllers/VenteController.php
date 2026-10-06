<?php
// app/Http/Controllers/VenteController.php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\LigneVente;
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
        $ventes = Vente::with(['client', 'user', 'lignes.animal.espece', 'lignes.produit'])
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

        $catalogueAnimaux = $animaux->map(fn($a) => [
            'id'    => $a->id,
            'nom'   => ($a->nom ?: ($a->espece->nom ?? 'Animal #' . $a->id)) . ($a->race ? ' (' . $a->race->nom . ')' : ''),
            'prix'  => (float) $a->prix,
        ])->values();

        $catalogueProduits = $produits->map(fn($p) => [
            'id'    => $p->id,
            'nom'   => $p->nom . ' (' . $p->quantite_stock . ' ' . $p->unite . ' dispo)',
            'prix'  => (float) $p->prix,
            'stock' => (float) $p->quantite_stock,
            'unite' => $p->unite,
        ])->values();

        return view('admin.ventes.create', compact(
            'animaux', 'produits', 'clients', 'catalogueAnimaux', 'catalogueProduits'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'      => 'required|date',
            'client_id' => 'nullable|exists:clients,id',
            'acompte'   => 'nullable|numeric|min:0',
            'lignes'    => 'required|array|min:1',
            'lignes.*.type'       => 'required|in:animal,produit',
            'lignes.*.article_id' => 'required|integer',
            'lignes.*.quantite'   => 'required|numeric|min:0.01',
        ]);

        $vente = DB::transaction(function () use ($validated) {
            $totalVente = 0;
            $lignesData = [];

            foreach ($validated['lignes'] as $ligne) {
                if ($ligne['type'] === 'animal') {
                    $animal = Animal::whereIn('statut', ['disponible', 'en_soin'])->findOrFail($ligne['article_id']);
                    $qte    = (float) ($ligne['quantite'] ?? 1);
                    $prixU  = (float) $animal->prix;
                    $st     = $prixU * $qte;
                    $totalVente += $st;

                    // Mise à jour du statut de l'animal
                    $animal->statut = 'vendu';
                    $animal->save();

                    $designation = ($animal->nom ?: ($animal->espece->nom ?? 'Animal')) . ($animal->race ? ' (' . $animal->race->nom . ')' : '');

                    $lignesData[] = [
                        'type_article'  => 'animal',
                        'animal_id'     => $animal->id,
                        'produit_id'    => null,
                        'designation'   => $designation,
                        'quantite'      => $qte,
                        'prix_unitaire' => $prixU,
                        'sous_total'    => $st,
                    ];
                } else {
                    $produit = Produit::findOrFail($ligne['article_id']);
                    $qte     = (float) $ligne['quantite'];
                    
                    if ($produit->quantite_stock < $qte) {
                        throw new \Exception("Stock insuffisant pour le produit « {$produit->nom} » (disponible : {$produit->quantite_stock}).");
                    }

                    $prixU  = (float) $produit->prix;
                    $st     = $prixU * $qte;
                    $totalVente += $st;

                    // Mettre à jour le stock
                    $produit->mettreAJourStock($qte, 'sortie');

                    $lignesData[] = [
                        'type_article'  => 'produit',
                        'animal_id'     => null,
                        'produit_id'    => $produit->id,
                        'designation'   => $produit->nom,
                        'quantite'      => $qte,
                        'prix_unitaire' => $prixU,
                        'sous_total'    => $st,
                    ];
                }
            }

            $acompte  = (float) ($validated['acompte'] ?? 0);
            $reliquat = max(0, $totalVente - $acompte);

            // Génération numéro de facture
            $annee = date('Y');
            $dernierId = Vente::max('id') ?? 0;
            $numFacture = 'FACT-' . $annee . '-' . str_pad($dernierId + 1, 5, '0', STR_PAD_LEFT);

            $vente = Vente::create([
                'numero_facture' => $numFacture,
                'date'           => $validated['date'],
                'type_vente'     => count($lignesData) === 1 ? $lignesData[0]['type_article'] : 'mixte',
                'quantite'       => count($lignesData),
                'prix'           => $totalVente,
                'acompte'        => $acompte,
                'reliquat'       => $reliquat,
                'client_id'      => $validated['client_id'] ?? null,
                'user_id'        => Auth::id(),
            ]);

            foreach ($lignesData as $ld) {
                $ld['vente_id'] = $vente->id;
                LigneVente::create($ld);
            }

            ActivityLog::log('created', "Vente {$numFacture} enregistrée (" . count($lignesData) . " articles, Total: {$totalVente} FCFA)", 'Vente', $vente->id);

            return $vente;
        });

        return redirect()->route('admin.ventes.index')
                         ->with('success', "Vente {$vente->numeroFacture()} enregistrée avec succès.");
    }

    public function show(Vente $vente)
    {
        $vente->load('client', 'user', 'lignes.animal.espece', 'lignes.produit');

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
            'acompte'  => $acompte,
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
     * reproduisant fidèlement le modèle officiel "Ferme BDD".
     */
    public function exportFacturePdf(Vente $vente)
    {
        $vente->load(['client', 'user', 'lignes.animal.espece.categorie', 'lignes.produit']);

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