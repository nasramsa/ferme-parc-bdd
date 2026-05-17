@extends('layouts.admin')
@section('title', 'Détail vente')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.ventes.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Détail de la vente</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Date</dt><dd class="font-medium">{{ $vente->date->format('d/m/Y') }}</dd></div>
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium">{{ ucfirst($vente->type_vente) }}</dd></div>
        <div><dt class="text-gray-500">Article</dt>
            <dd class="font-medium">{{ $vente->animal?->nom ?? $vente->produit?->nom ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Client</dt>
            <dd class="font-medium">{{ $vente->client?->nom ?? 'Anonyme' }}</dd></div>
        <div><dt class="text-gray-500">Quantité</dt><dd class="font-medium">{{ $vente->quantite }}</dd></div>
        <div><dt class="text-gray-500">Prix unitaire</dt>
            <dd class="font-medium">{{ number_format($vente->prix, 0, ',', ' ') }} FCFA</dd></div>
        <div><dt class="text-gray-500">Total</dt>
            <dd class="font-bold text-green-700 text-base">
                {{ number_format($vente->calculerTotal(), 0, ',', ' ') }} FCFA
            </dd></div>
        <div><dt class="text-gray-500">Enregistré par</dt><dd class="font-medium">{{ $vente->user->name }}</dd></div>
    </dl>
</div>

@endsection