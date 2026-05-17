@extends('layouts.admin')
@section('title', 'Ventes')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">💰 Ventes</h1>
    <a href="{{ route('admin.ventes.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Enregistrer une vente
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Article</th>
                <th class="px-4 py-3 text-left">Client</th>
                <th class="px-4 py-3 text-left">Qté</th>
                <th class="px-4 py-3 text-left">Prix</th>
                <th class="px-4 py-3 text-left">Total</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($ventes as $vente)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $vente->date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded text-xs
                        {{ $vente->type_vente == 'animal' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                        {{ ucfirst($vente->type_vente) }}
                    </span>
                </td>
                <td class="px-4 py-3 font-medium">
                    {{ $vente->animal?->nom ?? $vente->animal?->espece?->nom ?? $vente->produit?->nom ?? '—' }}
                </td>
                <td class="px-4 py-3">{{ $vente->client?->nom ?? '—' }}</td>
                <td class="px-4 py-3">{{ $vente->quantite }}</td>
                <td class="px-4 py-3">{{ number_format($vente->prix, 0, ',', ' ') }} FCFA</td>
                <td class="px-4 py-3 font-medium text-green-700">
                    {{ number_format($vente->calculerTotal(), 0, ',', ' ') }} FCFA
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.ventes.show', $vente) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">Aucune vente.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $ventes->links() }}</div>
</div>

@endsection