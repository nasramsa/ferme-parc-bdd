@extends('layouts.admin')
@section('title', 'Ventes')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Ventes</h1>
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
                <td class="px-4 py-3 font-semibold text-gray-900 text-xs">
                    {{ $vente->numeroFacture() }}<br>
                    <span class="font-normal text-gray-400">{{ $vente->date->format('d/m/Y') }}</span>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded text-xs
                        {{ $vente->type_vente == 'animal' ? 'bg-green-100 text-green-700' : ($vente->type_vente == 'produit' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700') }}">
                        {{ ucfirst($vente->type_vente) }}
                    </span>
                </td>
                <td class="px-4 py-3 font-medium text-xs">
                    @if($vente->lignes && $vente->lignes->count() > 0)
                        {{ $vente->lignes->pluck('designation')->join(', ') }}
                    @else
                        {{ $vente->animal?->nom ?? $vente->animal?->espece?->nom ?? $vente->produit?->nom ?? '—' }}
                    @endif
                </td>
                <td class="px-4 py-3 text-xs">{{ $vente->client ? ($vente->client->prenom . ' ' . $vente->client->nom) : 'Comptant' }}</td>
                <td class="px-4 py-3 text-center text-xs">{{ $vente->lignes->count() ?: $vente->quantite }}</td>
                <td class="px-4 py-3 font-bold text-green-700 text-xs">
                    {{ number_format($vente->calculerTotal(), 0, ',', ' ') }} FCFA
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.ventes.show', $vente) }}"
                       class="text-blue-600 hover:underline text-xs mr-2">Voir</a>
                    <a href="{{ route('admin.ventes.facture.pdf', $vente) }}"
                       target="_blank"
                       title="Télécharger la facture PDF"
                       class="inline-flex items-center gap-1 text-xs text-green-700 hover:text-green-900 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v10a2 2 0 01-2 2z" />
                        </svg>
                        PDF
                    </a>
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