<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function store(Request $request, Animal $animal)
    {
        $request->validate([
            'type'    => 'required|in:photo,video',
            'fichier' => 'required_if:type,photo|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'url'     => 'required_if:type,video|nullable|url',
            'titre'   => 'nullable|string|max:150',
        ]);

        if ($request->type === 'video') {
            $path = $request->url;
        } else {
            $path = $request->file('fichier')->store('animaux', 'public');
        }

        // Si c'est la première photo, elle devient principale
        $estPrincipale = $animal->medias()
                                ->where('type', 'photo')
                                ->count() === 0;

        Media::create([
            'type'           => $request->type,
            'path'           => $path,
            'titre'          => $request->titre,
            'entite_type'    => Animal::class,
            'entite_id'      => $animal->id,
            'est_principale' => $estPrincipale,
        ]);

        return back()->with('success', 'Média ajouté.');
    }

    public function setPrincipale(Media $media)
    {
        // Retire principale de toutes les photos de cet animal
        Media::where('entite_type', Animal::class)
             ->where('entite_id', $media->entite_id)
             ->update(['est_principale' => false]);

        $media->update(['est_principale' => true]);
        return back()->with('success', 'Photo principale définie.');
    }

    public function destroy(Media $media)
    {
        if (!str_starts_with($media->path, 'http')) {
            Storage::disk('public')->delete($media->path);
        }
        $media->delete();
        return back()->with('success', 'Média supprimé.');
    }
}