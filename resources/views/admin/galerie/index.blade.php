@extends('layouts.admin')
@section('title', 'Galerie de la ferme')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Galerie de la ferme</h1>
        <p class="text-sm text-gray-500 mt-1">Photos affichées sur la vitrine publique</p>
    </div>
    <a href="{{ route('admin.galerie.create') }}"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium
              hover:bg-green-800 transition">
        + Ajouter une photo
    </a>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @forelse($galeries as $photo)
    <div class="bg-white rounded-2xl shadow overflow-hidden group">
        <div class="relative">
            <img src="{{ $photo->getPhotoUrl() }}"
                 alt="{{ $photo->titre ?? '' }}"
                 class="w-full h-48 object-cover group-hover:scale-105
                        transition-transform duration-300">
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100
                        transition flex items-center justify-center">
                <form method="POST"
                      action="{{ route('admin.galerie.destroy', $photo) }}"
                      onsubmit="return confirm('Supprimer cette photo ?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
            @if(!$photo->active)
            <span class="absolute top-2 right-2 bg-gray-800/70 text-white text-xs
                         px-2 py-0.5 rounded-full">
                Masquée
            </span>
            @endif
        </div>
        <div class="p-3">
            <p class="font-medium text-sm text-gray-800 truncate">
                {{ $photo->titre ?? 'Sans titre' }}
            </p>
            <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full mt-1 inline-block">
                {{ ucfirst($photo->categorie) }}
            </span>
        </div>
    </div>
    @empty
    <div class="col-span-4 py-16 text-center text-gray-400">
        <p class="text-sm text-gray-500 mb-3">Aucune photo dans la galerie.</p>
        <p class="text-sm">Aucune photo dans la galerie.</p>
        <a href="{{ route('admin.galerie.create') }}"
           class="inline-block mt-3 bg-green-700 text-white px-4 py-2
                  rounded-xl text-sm hover:bg-green-800 transition">
            + Ajouter la première photo
        </a>
    </div>
    @endforelse
</div>

@endsection