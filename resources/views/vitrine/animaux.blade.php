@extends('layouts.vitrine')
@section('title', 'Nos animaux — Ferme Parc BDD')

@section('content')

<div class="bg-green-900 text-white py-12 px-8 text-center">
    <h1 class="text-4xl font-bold">Nos animaux</h1>
    <p class="text-green-200 mt-2">Tous nos animaux disponibles à l'achat</p>
</div>

<div class="max-w-6xl mx-auto px-8 py-12">

    {{-- Filtres --}}
    <form method="GET" class="flex gap-3 mb-10 flex-wrap items-center">
        <select name="categorie"
                class="border rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 bg-white shadow-sm">
            <option value="">Toutes catégories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('categorie') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->nom }}
                </option>
            @endforeach
        </select>
        <button type="submit"
                class="bg-green-800 text-white px-6 py-2 rounded-xl text-sm hover:bg-green-900 transition">
            Filtrer
        </button>
        @if(request('categorie'))
        <a href="{{ route('vitrine.animaux') }}"
           class="text-gray-500 text-sm hover:underline">Réinitialiser</a>
        @endif
        <span class="text-gray-400 text-sm ml-auto">{{ $animaux->total() }} animal(s) trouvé(s)</span>
    </form>

    {{-- Grille --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($animaux as $animal)
        <a href="{{ route('vitrine.animal', $animal) }}"
           class="group bg-white rounded-2xl shadow hover:shadow-xl transition-all overflow-hidden">
            @if($animal->photoPrincipale->first())
                <div class="overflow-hidden h-48">
                    <img src="{{ $animal->photoPrincipale->first()->getUrl() }}"
                         alt="{{ $animal->espece->nom }}"
                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
            @else
                <div class="w-full h-48 bg-green-50 flex items-center justify-center text-5xl">🐾</div>
            @endif
            <div class="p-4">
                <h3 class="font-bold text-gray-800">{{ $animal->nom ?? $animal->espece->nom }}</h3>
                <p class="text-sm text-gray-500">{{ $animal->espece->nom }}</p>
                @if($animal->race)
                    <p class="text-xs text-gray-400">{{ $animal->race->nom }}</p>
                @endif
                <div class="flex items-center justify-between mt-3">
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">
                        Disponible
                    </span>
                    <span class="text-green-700 text-xs font-medium">Voir →</span>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-4 text-center py-20">
            <p class="text-5xl mb-4">🐾</p>
            <p class="text-gray-400">Aucun animal disponible dans cette catégorie.</p>
            <a href="{{ route('vitrine.animaux') }}" class="text-green-700 text-sm hover:underline mt-2 block">
                Voir toutes les catégories
            </a>
        </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $animaux->withQueryString()->links() }}</div>
</div>

@endsection