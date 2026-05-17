@extends('layouts.vitrine')
@section('title', ($animal->nom ?? $animal->espece->nom) . ' — Ferme Parc BDD')

@section('content')

<div class="max-w-4xl mx-auto px-8 py-12">

    <a href="{{ route('vitrine.animaux') }}"
       class="text-gray-500 text-sm hover:underline flex items-center gap-1 mb-6">
        ← Retour aux animaux
    </a>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        {{-- Photo principale --}}
        @if($animal->photoPrincipale->first())
            <img src="{{ $animal->photoPrincipale->first()->getUrl() }}"
                 alt="{{ $animal->espece->nom }}"
                 class="w-full h-80 object-cover">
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
                     class="w-full h-32 object-cover rounded-xl hover:opacity-90 transition cursor-pointer">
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

@endsection