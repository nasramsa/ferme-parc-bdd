<?php

namespace App\Http\Controllers;

use App\Models\Espece;
use App\Models\Race;
use App\Models\Categorie;
use Illuminate\Http\Request;

class EspeceController extends Controller
{
    public function index()
    {
        $especes = Espece::with('categorie', 'races', 'animaux')->get();
        return view('admin.especes.index', compact('especes'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('admin.especes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:100',
            'description'  => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        Espece::create($validated);

        return redirect()->route('admin.especes.index')
                         ->with('success', 'Espèce ajoutée.');
    }

    public function show(Espece $espece)
    {
        $espece->load('categorie', 'races', 'animaux');
        return view('admin.especes.show', compact('espece'));
    }

    public function edit(Espece $espece)
    {
        $categories = Categorie::all();
        return view('admin.especes.edit', compact('espece', 'categories'));
    }

    public function update(Request $request, Espece $espece)
    {
        $validated = $request->validate([
            'nom'          => 'required|string|max:100',
            'description'  => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        $espece->update($validated);

        return redirect()->route('admin.especes.index')
                         ->with('success', 'Espèce mise à jour.');
    }

    public function destroy(Espece $espece)
    {
        // Vérifie qu'il n'y a pas d'animaux liés avant de supprimer
        if ($espece->animaux()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une espèce qui a des animaux.');
        }

        $espece->delete();

        return redirect()->route('admin.especes.index')
                         ->with('success', 'Espèce supprimée.');
    }
}