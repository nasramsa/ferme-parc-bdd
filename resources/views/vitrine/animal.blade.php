@extends('layouts.vitrine')
@section('title', ($animal->nom ?? $animal->espece->nom) . ' — Ferme Parc BDD')

@section('content')

<div class="max-w-4xl mx-auto px-8 py-12" x-data="{ photoActuelle: '', lightboxOuvert: false }">

    <a href="{{ route('vitrine.animaux') }}"
       class="text-gray-500 text-sm hover:underline flex items-center gap-1 mb-6">
        ← Retour aux animaux
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        {{-- Photo principale (cliquable) --}}
        @if($animal->photoPrincipale->first())
            <img src="{{ $animal->photoPrincipale->first()->getUrl() }}"
                 alt="{{ $animal->espece->nom }}"
                 class="w-full h-80 object-cover cursor-pointer hover:opacity-90 transition"
                 @click="photoActuelle = '{{ $animal->photoPrincipale->first()->getUrl() }}'; lightboxOuvert = true">
        @else
            <div class="w-full h-80 bg-green-50 flex items-center justify-center text-8xl">🐾</div>
        @endif

        <div class="p-8">

            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">
                        {{ $animal->nom ?? $animal->espece->nom }}
                    </h1>
                    <p class="text-gray-500 mt-1">
                        {{ $animal->espece->nom }}
                        @if($animal->race) · {{ $animal->race->nom }} @endif
                    </p>
                </div>
                <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-medium">
                    Disponible
                </span>
            </div>

            <dl class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8 p-6 bg-gray-50 rounded-xl">
                <div class="text-center">
                    <dt class="text-xs text-gray-400 uppercase tracking-wide">Catégorie</dt>
                    <dd class="font-semibold text-gray-800 mt-1">{{ $animal->espece->categorie->nom }}</dd>
                </div>
                <div class="text-center">
                    <dt class="text-xs text-gray-400 uppercase tracking-wide">Espèce</dt>
                    <dd class="font-semibold text-gray-800 mt-1">{{ $animal->espece->nom }}</dd>
                </div>
                <div class="text-center">
                    <dt class="text-xs text-gray-400 uppercase tracking-wide">Sexe</dt>
                    <dd class="font-semibold text-gray-800 mt-1">{{ ucfirst($animal->sexe) }}</dd>
                </div>
                <div class="text-center">
                    <dt class="text-xs text-gray-400 uppercase tracking-wide">Origine</dt>
                    <dd class="font-semibold text-gray-800 mt-1">{{ $animal->pays_origine ?? '—' }}</dd>
                </div>
            </dl>

            {{-- Galerie --}}
            @if($animal->medias->where('type','photo')->count() > 1)
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Galerie photos</h2>
            <div class="grid grid-cols-3 gap-3 mb-8">
                @foreach($animal->medias->where('type','photo') as $photo)
                <img src="{{ $photo->getUrl() }}" alt=""
                     class="w-full h-32 object-cover rounded-xl hover:opacity-90 transition cursor-pointer"
                     @click="photoActuelle = '{{ $photo->getUrl() }}'; lightboxOuvert = true"
                     title="Cliquez pour agrandir">
                @endforeach
            </div>
            @endif

            {{-- Vidéos --}}
            @if($animal->medias->where('type','video')->count() > 0)
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Vidéos</h2>
            <div class="space-y-2 mb-8">
                @foreach($animal->medias->where('type','video') as $video)
                <a href="{{ $video->getUrl() }}" target="_blank"
                   class="flex items-center gap-2 text-blue-600 hover:underline text-sm">
                    ▶ {{ $video->titre ?? 'Voir la vidéo' }}
                </a>
                @endforeach
            </div>
            @endif

            {{-- CTA --}}
            <div class="border-t pt-6 flex gap-4 flex-wrap">
                <a href="{{ route('vitrine.contact') }}"
                   class="bg-green-800 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-900 transition">
                    Nous contacter pour cet animal
                </a>
                <a href="{{ route('vitrine.animaux') }}"
                   class="border border-gray-300 text-gray-600 px-8 py-3 rounded-full hover:bg-gray-50 transition">
                    Voir d'autres animaux
                </a>
            </div>

        </div>
    </div>
</div>

{{-- Lightbox pour agrandir les photos --}}
<div x-show="lightboxOuvert" 
     x-transition
     @click.self="lightboxOuvert = false"
     @keydown.escape="lightboxOuvert = false"
     class="fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4"
     style="display: none;">
    
    <div class="relative max-w-5xl w-full">
        {{-- Image agrandie --}}
        <img :src="photoActuelle" alt=""
             class="w-full h-auto rounded-lg max-h-96">
        
        {{-- Bouton fermer --}}
        <button @click="lightboxOuvert = false"
                class="absolute top-4 right-4 bg-white rounded-full p-2 hover:bg-gray-200 transition z-10"
                title="Fermer (Échap)">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        
        {{-- Info en bas --}}
        <p class="text-white text-sm text-center mt-4 opacity-75">Cliquez pour fermer ou appuyez sur Échap</p>
    </div>
</div>

@endsection