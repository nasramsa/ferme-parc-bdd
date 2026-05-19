<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produits = Produit::paginate(15);
        return view('admin.produits.index', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.produits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'            => 'required|string|max:100',
            'type'           => 'nullable|string|max:100',
            'quantite_stock' => 'required|numeric|min:0',
            'seuil_alerte'   => 'required|numeric|min:0',
            'prix'           => 'required|numeric|min:0',
            'unite'          => 'nullable|string|max:50',
        ]);

        Produit::create($validated);

        return redirect()->route('admin.produits.index')
                         ->with('success', 'Produit ajouté.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produit $produit)
    {
        return view('admin.produits.show', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $produit)
    {
        return view('admin.produits.edit', compact('produit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:100',
            'type'         => 'nullable|string|max:100',
            'seuil_alerte' => 'required|numeric|min:0',
            'prix'         => 'required|numeric|min:0',
            'unite'        => 'nullable|string|max:50',
        ]);

        $produit->update($validated);

        return redirect()->route('admin.produits.index')
                         ->with('success', 'Produit mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('admin.produits.index')
                         ->with('success', 'Produit supprimé.');
    }
}
