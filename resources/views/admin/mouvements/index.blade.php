@extends('layouts.admin')
@section('title', 'Mouvements de stock')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📊 Mouvements de stock</h1>
    <a href="{{ route('admin.mouvements.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Enregistrer un mouvement
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Produit</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Quantité</th>
                <th class="px-4 py-3 text-left">Motif</th>
                <th class="px-4 py-3 text-left">Enregistré par</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($mouvements as $mvt)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $mvt->date->format('d/m/Y') }}</td>
                <td class="px-4 py-3 font-medium">{{ $mvt->produit->nom }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded text-xs
                        {{ $mvt->type == 'entree' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $mvt->type == 'entree' ? '⬆️ Entrée' : '⬇️ Sortie' }}
                    </span>
                </td>
                <td class="px-4 py-3">{{ $mvt->quantite }} {{ $mvt->produit->unite }}</td>
                <td class="px-4 py-3">{{ $mvt->motif ?? '—' }}</td>
                <td class="px-4 py-3">{{ $mvt->user->name }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun mouvement.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $mouvements->links() }}</div>
</div>

@endsection