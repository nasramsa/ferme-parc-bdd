@extends('layouts.admin')
@section('title', 'Détail produit')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.produits.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $produit->nom }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Type</dt><dd class="font-medium">{{ $produit->type ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Unité</dt><dd class="font-medium">{{ $produit->unite ?? '—' }}</dd></div>
            <div><dt class="text-gray-500">Stock actuel</dt>
                 <dd class="font-medium {{ $produit->estStockBas() ? 'text-red-600' : 'text-green-700' }}">
                     {{ $produit->quantite_stock }} {{ $produit->unite }}
                 </dd>
            </div>
            <div><dt class="text-gray-500">Seuil alerte</dt>
                 <dd class="font-medium">{{ $produit->seuil_alerte }} {{ $produit->unite }}</dd></div>
            <div><dt class="text-gray-500">Prix unitaire</dt>
                 <dd class="font-medium">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</dd></div>
            <div><dt class="text-gray-500">État stock</dt>
                 <dd>
                     @if($produit->estStockBas())
                         <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs">Stock bas</span>
                     @else
                         <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">OK</span>
                     @endif
                 </dd>
            </div>
        </dl>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('admin.produits.edit', $produit) }}"
               class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                      hover:bg-blue-700 hover:shadow-lg transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('admin.mouvements.create') }}"
               class="inline-flex items-center gap-2 bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                      hover:bg-green-800 hover:shadow-lg transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Mouvement stock
            </a>
        </div>
    </div>

    {{-- Derniers mouvements --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Derniers mouvements</h2>
        @forelse($produit->mouvements()->latest()->take(8)->get() as $mvt)
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <span class="{{ $mvt->type == 'entree' ? 'text-green-700' : 'text-red-600' }}">
                {{ $mvt->type == 'entree' ? '⬆️' : '⬇️' }} {{ $mvt->quantite }} {{ $produit->unite }}
            </span>
            <span class="text-gray-400 text-xs">{{ $mvt->date->format('d/m/Y') }}</span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucun mouvement.</p>
        @endforelse
    </div>
</div>

@endsection