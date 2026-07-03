<?php

namespace App\Http\Controllers;

use App\Models\Galerie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalerieController extends Controller
{
    // Back-office
    public function index()
    {
        $galeries = Galerie::orderBy('ordre')->paginate(20);
        return view('admin.galerie.index', compact('galeries'));
    }

    public function create()
    {
        return view('admin.galerie.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'       => 'nullable|string|max:200',
            'description' => 'nullable|string',
            'categorie'   => 'required|string|in:ferme,paysage,evenements,equipe',
            'photo'       => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'ordre'       => 'integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $validated['path'] = $request->file('photo')->store('galerie', 'public');
        }

        $validated['active'] = $request->has('active');
        $validated['ordre'] = $request->ordre ?? 0;

        Galerie::create($validated);

        return redirect()->route('admin.galerie.index')
                         ->with('success', 'Photo ajoutée à la galerie.');
    }

    public function destroy(Galerie $galerie)
    {
        if ($galerie->path) {
            Storage::disk('public')->delete($galerie->path);
        }
        $galerie->delete();
        return redirect()->route('admin.galerie.index')
                         ->with('success', 'Photo supprimée.');
    }

    // Vitrine publique
    public function vitrine()
    {
        $galeries = Galerie::where('active', true)
                           ->orderBy('categorie')
                           ->orderBy('ordre')
                           ->get()
                           ->groupBy('categorie');
        return view('vitrine.galerie', compact('galeries'));
    }
}
