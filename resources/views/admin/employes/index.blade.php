@extends('layouts.admin')
@section('title', 'Employés')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">👥 Employés</h1>
    <a href="{{ route('admin.employes.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un employé
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Prénom</th>
                <th class="px-4 py-3 text-left">Poste</th>
                <th class="px-4 py-3 text-left">Contact</th>
                <th class="px-4 py-3 text-left">Compte système</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($employes as $employe)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $employe->nom }}</td>
                <td class="px-4 py-3">{{ $employe->prenom ?? '—' }}</td>
                <td class="px-4 py-3">{{ $employe->role }}</td>
                <td class="px-4 py-3">{{ $employe->contact ?? '—' }}</td>
                <td class="px-4 py-3">
                    @if($employe->user)
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                            {{ $employe->user->name }}
                        </span>
                    @else
                        <span class="text-gray-400 text-xs">—</span>
                    @endif
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.employes.show', $employe) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <a href="{{ route('admin.employes.edit', $employe) }}"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    <form method="POST" action="{{ route('admin.employes.destroy', $employe) }}"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun employé.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $employes->links() }}</div>
</div>

@endsection