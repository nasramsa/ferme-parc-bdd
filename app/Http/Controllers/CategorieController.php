<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('especes', 'animaux')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:100|unique:categories,nom',
            'description' => 'nullable|string',
        ]);

        Categorie::create($validated);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Catégorie ajoutée.');
    }

    public function edit(Categorie $categorie)
    {
        return view('admin.categories.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:100|unique:categories,nom,' . $categorie->id,
            'description' => 'nullable|string',
        ]);

        $categorie->update($validated);

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->animaux()->count() > 0 || $categorie->especes()->count() > 0) {
            return back()->with('error', 'Impossible — cette catégorie a des animaux ou espèces liés.');
        }
        $categorie->delete();
        return redirect()->route('admin.categories.index')
                         ->with('success', 'Catégorie supprimée.');
    }
}