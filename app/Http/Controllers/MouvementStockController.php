<?php
// app/Http/Controllers/MouvementStockController.php

namespace App\Http\Controllers;

use App\Models\MouvementStock;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;

class MouvementStockController extends Controller
{
    public function index()
    {
        $mouvements = MouvementStock::with('produit', 'user')->latest()->paginate(20);

        return view('admin.mouvements.index', compact('mouvements'));
    }

    public function create()
    {
        $produits = Produit::orderBy('nom')->get();

        return view('admin.mouvements.create', compact('produits'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'       => 'required|date',
            'type'       => 'required|in:entree,sortie',
            'quantite'   => 'required|numeric|min:0.01',
            'motif'      => 'nullable|string|max:200',
            'produit_id' => 'required|exists:produits,id',
        ]);

        // DB::transaction — si la mise à jour du stock échoue, le mouvement n'est pas créé
        DB::transaction(function () use ($validated) {
            $mouvement = MouvementStock::create([
                ...$validated,
                'user_id' => Auth::id(),
            ]);

            $produit = Produit::find($validated['produit_id']);
            $produit->mettreAJourStock($validated['quantite'], $validated['type']);

            ActivityLog::log('created', "Mouvement stock ({$validated['type']}) : {$produit->nom}", 'MouvementStock', $mouvement->id);
        });

        return redirect()->route('admin.mouvements.index')
                         ->with('success', 'Mouvement enregistré — stock mis à jour.');
    }

    public function show(MouvementStock $mouvement)
    {
        return view('admin.mouvements.show', compact('mouvement'));
    }

    // Les mouvements de stock ne sont pas modifiables — on crée un mouvement correctif
    public function edit(MouvementStock $mouvement)
    {
        return redirect()->route('admin.mouvements.index')
                         ->with('error', 'Un mouvement de stock ne peut pas être modifié. Créez un mouvement correctif.');
    }

    public function update(Request $request, MouvementStock $mouvement)
    {
        return redirect()->route('admin.mouvements.index');
    }

    public function destroy(MouvementStock $mouvement)
    {
        $mouvementId = $mouvement->id;
        $mouvement->delete();

        ActivityLog::log('deleted', "Mouvement stock supprimé", 'MouvementStock', $mouvementId);

        return redirect()->route('admin.mouvements.index')
                         ->with('success', 'Mouvement supprimé.');
    }
}