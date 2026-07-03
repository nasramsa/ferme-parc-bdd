@extends('layouts.admin')
@section('title', 'Gestion À Propos')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Sections À Propos</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez le contenu de la page À Propos de la vitrine.</p>
    </div>
    <a href="{{ route('admin.apropos.create') }}"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-green-800 transition">
        + Ajouter une section
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-left text-sm whitespace-nowrap">
        <thead class="bg-gray-50 text-gray-600 border-b">
            <tr>
                <th class="px-6 py-4 font-medium">Ordre</th>
                <th class="px-6 py-4 font-medium">Titre</th>
                <th class="px-6 py-4 font-medium">Section</th>
                <th class="px-6 py-4 font-medium">Photo</th>
                <th class="px-6 py-4 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($sections as $section)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">{{ $section->ordre }}</td>
                <td class="px-6 py-4 font-medium text-gray-900">{{ $section->titre }}</td>
                <td class="px-6 py-4">
                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                        {{ ucfirst($section->section) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($section->photo)
                        <img src="{{ asset('storage/' . $section->photo) }}" alt="" class="w-10 h-10 object-cover rounded">
                    @else
                        <span class="text-gray-400 text-xs">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.apropos.edit', $section) }}"
                           class="text-blue-600 hover:text-blue-800" title="Modifier">
                            ✏️
                        </a>
                        <form method="POST" action="{{ route('admin.apropos.destroy', $section) }}"
                              onsubmit="return confirm('Supprimer cette section ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:text-red-800" title="Supprimer">
                                🗑️
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                    Aucune section trouvée. <a href="{{ route('admin.apropos.create') }}" class="text-green-600 hover:underline">Ajouter une section</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
