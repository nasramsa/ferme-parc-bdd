@extends('layouts.vitrine')
@section('title', 'Ferme Parc BDD — Accueil')
@section('description', 'Ferme Parc BDD — Paons, zèbres, autruches et bien plus à Bayakh, Sénégal')

@section('content')

{{-- Hero --}}
<section class="bg-green-900 text-white py-28 text-center px-4 relative overflow-hidden">
    <div class="relative z-10">
        <p class="text-green-300 text-sm uppercase tracking-widest mb-4">Bayakh, Sénégal</p>
        <h1 class="text-5xl font-bold mb-6 leading-tight">
            Bienvenue à la<br>Ferme Parc BDD
        </h1>
        <p class="text-green-200 text-lg mb-10 max-w-xl mx-auto">
            Découvrez notre collection unique d'animaux exceptionnels —
            paons, zèbres, autruches, tortues et bien plus encore.
        </p>
        <div class="flex gap-4 justify-center">
            <a href="{{ route('vitrine.animaux') }}"
               class="bg-white text-green-900 px-8 py-3 rounded-full font-semibold hover:bg-green-100 transition">
                Voir nos animaux
            </a>
            <a href="{{ route('vitrine.contact') }}"
               class="border border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-green-800 transition">
                Nous contacter
            </a>
        </div>
    </div>
</section>

{{-- Animaux en vedette --}}
<section class="py-20 px-8">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Nos animaux en vedette</h2>
            <p class="text-gray-500 mt-2">Une sélection de nos pensionnaires les plus remarquables</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($animauxEnVedette as $animal)
            <a href="{{ route('vitrine.animal', $animal) }}"
               class="group bg-white rounded-2xl shadow hover:shadow-xl transition-all overflow-hidden">
                @if($animal->medias->first())
                    <div class="overflow-hidden h-52">
                        <img src="{{ $animal->medias->first()->getUrl() }}"
                             alt="{{ $animal->espece->nom }}"
                             class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                @else
                    <div class="w-full h-52 bg-green-50 flex items-center justify-center text-6xl">🐾</div>
                @endif
                <div class="p-5">
                    <h3 class="font-bold text-gray-800 text-lg">{{ $animal->nom ?? $animal->espece->nom }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $animal->espece->nom }}
                        @if($animal->race) · {{ $animal->race->nom }} @endif
                    </p>
                    <span class="inline-block mt-3 bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full">
                        Disponible
                    </span>
                </div>
            </a>
            @empty
            <div class="col-span-3 text-center py-12 text-gray-400">
                Aucun animal en vedette pour le moment.
            </div>
            @endforelse
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('vitrine.animaux') }}"
               class="bg-green-800 text-white px-8 py-3 rounded-full hover:bg-green-900 transition">
                Voir tous nos animaux →
            </a>
        </div>
    </div>
</section>

{{-- Catégories --}}
<section class="bg-gray-50 py-20 px-8">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Nos catégories</h2>
            <p class="text-gray-500 mt-2">Des espèces diverses pour tous les projets</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($categories as $cat)
            @if($cat->animaux_count > 0)
            <a href="{{ route('vitrine.animaux', ['categorie' => $cat->id]) }}"
               class="bg-white rounded-2xl shadow p-6 text-center hover:shadow-lg hover:bg-green-50 transition">
                <p class="text-2xl mb-2">
                    @switch($cat->nom)
                        @case('Ornement') 🦚 @break
                        @case('Parc') 🦓 @break
                        @case('Rente') 🐄 @break
                        @case('Volaille') 🐓 @break
                        @case('Ratite') 🦤 @break
                        @case('Reptile') 🐢 @break
                        @default 🐾
                    @endswitch
                </p>
                <p class="font-semibold text-gray-800">{{ $cat->nom }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $cat->animaux_count }} animal(s)</p>
            </a>
            @endif
            @endforeach
        </div>
    </div>
</section>

{{-- Notre Ferme — Paysages & Lieux --}}
<section class="py-20 px-8">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Notre Ferme</h2>
            <p class="text-gray-500 mt-2">Découvrez les paysages et installations de la Ferme Parc BDD</p>
        </div>

        @if($galeries->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($galeries as $photo)
            <div class="group relative overflow-hidden rounded-2xl shadow-lg cursor-pointer h-64"
                 onclick="ouvrirModalFerme('{{ $photo->getPhotoUrl() }}', '{{ addslashes($photo->titre ?? 'Notre Ferme') }}', '{{ addslashes($photo->description ?? '') }}')">
                <img src="{{ $photo->getPhotoUrl() }}"
                     alt="{{ $photo->titre ?? 'Photo galerie' }}"
                     class="w-full h-full object-cover group-hover:scale-110 
                            transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent
                            opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        @if($photo->titre)
                        <p class="text-white font-medium text-sm">{{ $photo->titre }}</p>
                        @endif
                        @if($photo->description)
                        <p class="text-gray-300 text-xs mt-1">{{ Str::limit($photo->description, 60) }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('vitrine.galerie') }}"
               class="inline-block bg-green-700 text-white px-8 py-3 rounded-full 
                      hover:bg-green-800 transition font-medium">
                Voir toute la galerie →
            </a>
        </div>
        @else
        <p class="text-center text-gray-400 py-12">Galerie en cours de construction...</p>
        @endif
    </div>
</section>

{{-- Modal lightbox pour photos Notre Ferme --}}
<div id="modalFerme" class="fixed inset-0 bg-black/90 z-50 hidden"
     onclick="fermerModalFerme()">
    <div class="absolute inset-0 flex items-center justify-center p-4"
         onclick="event.stopPropagation()">
        <div class="max-w-4xl w-full">
            <button onclick="fermerModalFerme()"
                    class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">×</button>
            <img id="modalFerme-img" src="" alt=""
                 class="w-full max-h-screen object-contain rounded-xl">
            <div class="mt-3 text-center">
                <p id="modalFerme-titre" class="text-white font-medium"></p>
                <p id="modalFerme-desc" class="text-gray-400 text-sm mt-1"></p>
            </div>
        </div>
    </div>
</div>

<script>
function ouvrirModalFerme(url, titre, desc) {
    document.getElementById('modalFerme-img').src = url;
    document.getElementById('modalFerme-titre').textContent = titre;
    document.getElementById('modalFerme-desc').textContent = desc;
    document.getElementById('modalFerme').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function fermerModalFerme() {
    document.getElementById('modalFerme').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Fermer au clic sur Echap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') fermerModalFerme();
});
</script>

{{-- CTA Contact --}}
<section class="py-20 px-8 bg-green-900 text-white text-center">
    <h2 class="text-3xl font-bold mb-4">Intéressé par un de nos animaux ?</h2>
    <p class="text-green-200 mb-8 max-w-lg mx-auto">
        Contactez-nous pour toute demande d'achat, de visite ou de renseignement.
        Notre équipe vous répondra dans les 48h.
    </p>
    <a href="{{ route('vitrine.contact') }}"
       class="bg-white text-green-900 px-10 py-3 rounded-full font-semibold hover:bg-green-100 transition">
        Nous contacter
    </a>
</section>

@endsection