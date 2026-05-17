@extends('layouts.admin')
@section('title', 'Espèces & Races')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🔬 Espèces & Races</h1>
    <a href="{{ route('admin.especes.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter une espèce
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Espèce</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Races</th>
                <th class="px-4 py-3 text-left">Animaux</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($especes as $espece)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $espece->nom }}</td>
                <td class="px-4 py-3">{{ $espece->categorie->nom }}</td>
                <td class="px-4 py-3">{{ $espece->races->count() }}</td>
                <td class="px-4 py-3">{{ $espece->animaux->count() }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.especes.show', $espece) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <a href="{{ route('admin.especes.edit', $espece) }}"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    @if($espece->animaux->count() == 0)
                    <form method="POST" action="{{ route('admin.especes.destroy', $espece) }}"
                          onsubmit="return confirm('Supprimer cette espèce ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucune espèce.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection