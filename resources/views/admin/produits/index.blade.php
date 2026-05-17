@extends('layouts.admin')
@section('title', 'Produits')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📦 Produits & Stock</h1>
    @role('admin')
    <a href="{{ route('admin.produits.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un produit
    </a>
    @endrole
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Stock</th>
                <th class="px-4 py-3 text-left">Seuil alerte</th>
                <th class="px-4 py-3 text-left">Prix unitaire</th>
                <th class="px-4 py-3 text-left">État</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($produits as $produit)
            <tr class="hover:bg-gray-50 {{ $produit->estStockBas() ? 'bg-red-50' : '' }}">
                <td class="px-4 py-3 font-medium">{{ $produit->nom }}</td>
                <td class="px-4 py-3">{{ $produit->type ?? '—' }}</td>
                <td class="px-4 py-3">{{ $produit->quantite_stock }} {{ $produit->unite }}</td>
                <td class="px-4 py-3">{{ $produit->seuil_alerte }} {{ $produit->unite }}</td>
                <td class="px-4 py-3">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                <td class="px-4 py-3">
                    @if($produit->estStockBas())
                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs">⚠️ Stock bas</span>
                    @else
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">OK</span>
                    @endif
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.produits.edit', $produit) }}"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    @role('admin')
                    <form method="POST" action="{{ route('admin.produits.destroy', $produit) }}"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    @endrole
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Aucun produit.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $produits->links() }}</div>
</div>

@endsection