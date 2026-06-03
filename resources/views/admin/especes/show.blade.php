@extends('layouts.admin')
@section('title', 'Détail espèce')

@section('content')

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="{{ route('admin.especes.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $espece->nom }}</h1>
        <p class="text-gray-500 text-sm">{{ $espece->categorie->nom }}</p>
    </div>
    <a href="{{ route('admin.especes.edit', $espece) }}"
       class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
              hover:bg-blue-700 hover:shadow-lg transition duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Modifier
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Infos --}}
    <div class="bg-white rounded-xl shadow p-6">
        <dl class="space-y-3 text-sm">
            <div><dt class="text-gray-500">Catégorie</dt><dd class="font-medium">{{ $espece->categorie->nom }}</dd></div>
            <div><dt class="text-gray-500">Description</dt><dd class="font-medium">{{ $espece->description ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Nombre de races</dt><dd class="font-medium">{{ $espece->races->count() }}</dd></div>
            <div><dt class="text-gray-500">Animaux enregistrés</dt><dd class="font-medium">{{ $espece->animaux->count() }}</dd></div>
        </dl>
    </div>

    {{-- Races --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Races</h2>
        @forelse($espece->races as $race)
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <div>
                <p class="font-medium">{{ $race->nom }}</p>
                <p class="text-xs text-gray-400">{{ $race->type_production ?? '—' }} · {{ $race->origine ?? '—' }}</p>
            </div>
            <span class="text-gray-400 text-xs">{{ $race->animaux->count() }} animaux</span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune race enregistrée.</p>
        @endforelse
    </div>

</div>

@endsection