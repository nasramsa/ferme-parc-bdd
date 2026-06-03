@extends('layouts.vitrine')
@section('title', $animal->nom ?? $animal->espece->nom . ' — Ferme Parc BDD')

@section('content')

{{-- Hero avec photo --}}
<div class="relative h-96 overflow-hidden bg-gray-200">
    @php $photo = $animal->medias->where('type','photo')->where('est_principale',true)->first(); @endphp
    @if($photo)
        <img src="{{ $photo->getUrl() }}" alt="{{ $animal->nom ?? $animal->espece->nom }}"
             class="w-full h-full object-cover">
    @else
        <div class="w-full h-full bg-gradient-to-r from-green-100 to-green-50 flex items-center justify-center">
            <span class="text-8xl opacity-30">🐾</span>
        </div>
    @endif
</div>

<div class="max-w-5xl mx-auto px-8 py-12">
    
    {{-- En-tête avec titre et bouton retour --}}
    <div class="flex items-start justify-between gap-6 mb-8">
        <div>
            <a href="{{ route('vitrine.animaux') }}" class="text-green-700 hover:text-green-900 text-sm flex items-center gap-1 mb-3">
                ← Retour aux animaux
            </a>
            <h1 class="text-4xl font-bold text-gray-800">{{ $animal->nom ?? $animal->espece->nom }}</h1>
            @if($animal->race)
                <p class="text-lg text-gray-600 mt-1">{{ $animal->race->nom }}</p>
            @endif
        </div>
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap">
            ✓ Disponible
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Colonne principale --}}
        <div class="lg:col-span-2 space-y-8">

            {{-- Infos clés --}}
            <div class="bg-white rounded-2xl shadow p-8 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-6">À propos de cet animal</h2>
                
                <dl class="grid grid-cols-2 gap-6">
                    <div>
                        <dt class="text-sm text-gray-600 font-medium">Espèce</dt>
                        <dd class="text-lg font-semibold text-gray-800 mt-1">{{ $animal->espece->nom ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600 font-medium">Catégorie</dt>
                        <dd class="text-lg font-semibold text-gray-800 mt-1">{{ $animal->espece->categorie->nom ?? '—' }}</dd>
                    </div>
                    @if($animal->race)
                    <div>
                        <dt class="text-sm text-gray-600 font-medium">Race</dt>
                        <dd class="text-lg font-semibold text-gray-800 mt-1">{{ $animal->race->nom }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-sm text-gray-600 font-medium">Sexe</dt>
                        <dd class="text-lg font-semibold text-gray-800 mt-1">{{ ucfirst($animal->sexe) }}</dd>
                    </div>
                    @if($animal->date_entree)
                    <div>
                        <dt class="text-sm text-gray-600 font-medium">Arrivée à la ferme</dt>
                        <dd class="text-lg font-semibold text-gray-800 mt-1">{{ $animal->date_entree->format('d/m/Y') }}</dd>
                    </div>
                    @endif
                    @if($animal->pays_origine)
                    <div>
                        <dt class="text-sm text-gray-600 font-medium">Pays d'origine</dt>
                        <dd class="text-lg font-semibold text-gray-800 mt-1">{{ $animal->pays_origine }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Galerie photos --}}
            @if($animal->medias->where('type','photo')->count() > 1)
            <div class="bg-white rounded-2xl shadow overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Galerie photos</h3>
                </div>
                <div class="grid grid-cols-3 gap-2 p-4">
                    @foreach($animal->medias->where('type','photo') as $media)
                    <div class="rounded-lg overflow-hidden aspect-square bg-gray-100 hover:shadow-lg transition cursor-pointer">
                        <img src="{{ $media->getUrl() }}" alt="" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            
            {{-- Call-to-action Contact --}}
            <div class="bg-gradient-to-br from-green-700 to-green-900 rounded-2xl shadow-lg p-8 text-white text-center">
                <h3 class="text-2xl font-bold mb-3">Intéressé(e) ?</h3>
                <p class="text-green-100 text-sm mb-6">Contactez-nous pour plus d'informations sur cet animal ou pour organiser une visite.</p>
                <a href="{{ route('vitrine.contact') }}" 
                   class="inline-block w-full bg-white text-green-900 font-semibold py-3 px-4 rounded-xl 
                          hover:bg-green-50 transition text-center">
                    Nous contacter
                </a>
            </div>

            {{-- Info supplémentaire --}}
            <div class="bg-green-50 rounded-2xl p-6 border border-green-100">
                <h3 class="font-semibold text-gray-800 mb-3">Localisation</h3>
                <p class="text-gray-700 text-sm mb-4">
                    Situé à <strong>Bayakh, Sénégal</strong>, dans notre ferme parc BDD.
                </p>
                <a href="{{ route('vitrine.apropos') }}" class="text-green-700 hover:text-green-900 text-sm font-medium">
                    En savoir plus sur nous →
                </a>
            </div>

        </div>

    </div>

</div>

@endsection