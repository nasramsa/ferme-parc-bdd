<?php

namespace App\Http\Controllers;

use App\Models\GaleriePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalerieController extends Controller
{
    // Back-office
    public function index()
    {
        $photos = GaleriePhoto::orderBy('categorie')->orderBy('ordre')->get();
        return view('admin.galerie.index', compact('photos'));
    }

    public function create()
    {
        return view('admin.galerie.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'photo'       => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'categorie'   => 'required|string',
            'ordre'       => 'integer|min:0',
        ]);

        $path = $request->file('photo')->store('galerie', 'public');

        GaleriePhoto::create([
            'titre'       => $request->titre,
            'description' => $request->description,
            'path'        => $path,
            'categorie'   => $request->categorie,
            'ordre'       => $request->ordre ?? 0,
            'active'      => $request->has('active'),
        ]);

        return redirect()->route('admin.galerie.index')
                         ->with('success', 'Photo ajoutée.');
    }

    public function destroy(GaleriePhoto $galerie)
    {
        Storage::disk('public')->delete($galerie->path);
        $galerie->delete();
        return redirect()->route('admin.galerie.index')
                         ->with('success', 'Photo supprimée.');
    }

    // Vitrine publique
    public function vitrine()
    {
        $photos = GaleriePhoto::actives()
                              ->get()
                              ->groupBy('categorie');
        return view('vitrine.galerie', compact('photos'));
    }
}