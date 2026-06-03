<?php

namespace App\Http\Controllers;

use App\Models\APropos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AProposController extends Controller
{
    // Back-office
    public function index()
    {
        $sections = APropos::orderBy('ordre')->get();
        return view('admin.apropos.index', compact('sections'));
    }

    public function create()
    {
        return view('admin.apropos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre'   => 'required|string|max:200',
            'contenu' => 'required|string',
            'section' => 'required|string',
            'ordre'   => 'integer|min:0',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('apropos', 'public');
        }

        $validated['ordre'] = $request->ordre ?? 0;
        APropos::create($validated);

        return redirect()->route('admin.apropos.index')
                         ->with('success', 'Section À propos ajoutée.');
    }

    public function edit(APropos $apropos)
    {
        return view('admin.apropos.edit', compact('apropos'));
    }

    public function update(Request $request, APropos $apropos)
    {
        $validated = $request->validate([
            'titre'   => 'required|string|max:200',
            'contenu' => 'required|string',
            'section' => 'required|string',
            'ordre'   => 'integer|min:0',
            'photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            if ($apropos->photo) {
                Storage::disk('public')->delete($apropos->photo);
            }
            $validated['photo'] = $request->file('photo')
                                          ->store('apropos', 'public');
        }

        $validated['ordre'] = $request->ordre ?? $apropos->ordre;
        $apropos->update($validated);

        return redirect()->route('admin.apropos.index')
                         ->with('success', 'Section mise à jour.');
    }

    public function destroy(APropos $apropos)
    {
        if ($apropos->photo) {
            Storage::disk('public')->delete($apropos->photo);
        }
        $apropos->delete();
        return redirect()->route('admin.apropos.index')
                         ->with('success', 'Section supprimée.');
    }

    // Vitrine publique
    public function vitrine()
    {
        $sections = APropos::orderBy('ordre')
                           ->get()
                           ->groupBy('section');
        return view('vitrine.apropos', compact('sections'));
    }
}