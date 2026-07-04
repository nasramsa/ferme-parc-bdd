@extends('layouts.admin')
@section('title', 'Catégories')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Catégories</h1>
    <a href="{{ route('admin.categories.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter une catégorie
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-left">Espèces</th>
                <th class="px-4 py-3 text-left">Animaux</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($categories as $cat)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $cat->nom }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $cat->description ?? '—' }}</td>
                <td class="px-4 py-3">{{ $cat->especes_count }}</td>
                <td class="px-4 py-3">{{ $cat->animaux_count }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.categories.edit', $cat) }}"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    @if($cat->animaux_count == 0 && $cat->especes_count == 0)
                    <form method="POST"
                          action="{{ route('admin.categories.destroy', $cat) }}"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                    Aucune catégorie.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection