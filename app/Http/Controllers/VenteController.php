<?php
// app/Http/Controllers/VenteController.php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Animal;
use App\Models\Produit;
use App\Models\Client;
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
        // Seuls les animaux disponibles peuvent être vendus
        $animaux  = Animal::where('statut', 'disponible')->with('espece')->get();
        $produits = Produit::where('quantite_stock', '>', 0)->get();
        $clients  = Client::orderBy('nom')->get();

        return view('admin.ventes.create', compact('animaux', 'produits', 'clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'       => 'required|date',
            'type_vente' => 'required|in:animal,produit',
            'quantite'   => 'required|numeric|min:0.01',
            'prix'       => 'required|numeric|min:0',
            'animal_id'  => 'required_if:type_vente,animal|nullable|exists:animals,id',
            'produit_id' => 'required_if:type_vente,produit|nullable|exists:produits,id',
            'client_id'  => 'nullable|exists:clients,id',
        ]);

        DB::transaction(function () use ($validated) {
            $vente = Vente::create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            // Si c'est une vente d'animal — change son statut en "vendu"
            if ($validated['type_vente'] === 'animal' && $validated['animal_id']) {
                Animal::find($validated['animal_id'])->setStatut('vendu');
            }

            // Si c'est une vente de produit — décrémente le stock
            if ($validated['type_vente'] === 'produit' && $validated['produit_id']) {
                Produit::find($validated['produit_id'])
                       ->mettreAJourStock($validated['quantite'], 'sortie');
            }

            ActivityLog::log('created', "Vente enregistrée ({$validated['type_vente']})", 'Vente', $vente->id);
        });

        return redirect()->route('admin.ventes.index')
                         ->with('success', 'Vente enregistrée.');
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
        // Seul le prix peut être corrigé après coup
        $validated = $request->validate([
            'prix' => 'required|numeric|min:0',
        ]);

        $vente->update($validated);

        ActivityLog::log('updated', "Vente modifiée", 'Vente', $vente->id);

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
}