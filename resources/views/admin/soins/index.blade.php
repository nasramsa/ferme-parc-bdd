@extends('layouts.admin')
@section('title', 'Soins')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🩺 Soins</h1>
    <a href="{{ route('admin.soins.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Enregistrer un soin
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Animal</th>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Produit utilisé</th>
                <th class="px-4 py-3 text-left">Intervenant</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($soins as $soin)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">
                    {{ $soin->animal->nom ?? $soin->animal->espece->nom }}
                </td>
                <td class="px-4 py-3">{{ $soin->date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $soin->type_intervention)) }}</td>
                <td class="px-4 py-3">{{ $soin->produit_utilise ?? '—' }}</td>
                <td class="px-4 py-3">{{ $soin->user->name }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.soins.show', $soin) }}"
                       class="text-blue-600 hover:underline text-xs mr-2">Voir</a>
                    <a href="{{ route('admin.soins.edit', $soin) }}"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun soin enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $soins->links() }}</div>
</div>

@endsection