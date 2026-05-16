<?php
// app/Http/Controllers/MediaController.php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // Enregistre un nouveau média (photo ou vidéo) pour un animal
    public function store(Request $request, Animal $animal)
    {
        $request->validate([
            'type'    => 'required|in:photo,video,catalogue',
            'fichier' => 'required_if:type,photo,catalogue|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
            'url'     => 'required_if:type,video|nullable|url',
            'titre'   => 'nullable|string|max:150',
        ]);

        if ($request->type === 'video') {
            // Vidéo externe — on enregistre simplement l'URL
            $path = $request->url;
        } else {
            // Photo ou catalogue — stocké dans storage/app/public/medias/
            $path = $request->file('fichier')->store('medias', 'public');
        }

        $animal->medias()->create([
            'type'           => $request->type,
            'path'           => $path,
            'titre'          => $request->titre,
            'entite_type'    => Animal::class,
            'entite_id'      => $animal->id,
            'est_principale' => false,
        ]);

        return back()->with('success', 'Média ajouté.');
    }

    // Définit une photo comme photo principale de l'animal
    public function setPrincipale(Media $media)
    {
        // Retire l'attribut principale de toutes les autres photos de cet animal
        Media::where('entite_type', $media->entite_type)
             ->where('entite_id', $media->entite_id)
             ->update(['est_principale' => false]);

        $media->update(['est_principale' => true]);

        return back()->with('success', 'Photo principale définie.');
    }

    // Supprime un média et son fichier physique si applicable
    public function destroy(Media $media)
    {
        // Supprime le fichier physique si c'est un fichier local (pas une URL externe)
        if (!str_starts_with($media->path, 'http')) {
            Storage::disk('public')->delete($media->path);
        }

        $media->delete();

        return back()->with('success', 'Média supprimé.');
    }
}