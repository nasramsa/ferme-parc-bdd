@extends('layouts.admin')
@section('title', 'Gestion des Clients')

@section('content')

<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Clients</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez le répertoire de vos clients.</p>
    </div>
    <a href="{{ route('admin.clients.create') }}"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-green-800 transition">
        + Nouveau client
    </a>
</div>

{{-- Filtres --}}
<div class="bg-white p-4 rounded-2xl shadow mb-6">
    <form method="GET" action="{{ route('admin.clients.index') }}" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Recherche</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nom, contact, email..."
                   class="border-gray-300 rounded-lg text-sm focus:ring-green-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Type</label>
            <select name="type" class="border-gray-300 rounded-lg text-sm focus:ring-green-500">
                <option value="">Tous les types</option>
                <option value="particulier" {{ request('type') == 'particulier' ? 'selected' : '' }}>Particulier</option>
                <option value="professionnel" {{ request('type') == 'professionnel' ? 'selected' : '' }}>Professionnel</option>
                <option value="etablissement" {{ request('type') == 'etablissement' ? 'selected' : '' }}>Établissement</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-900">
                Filtrer
            </button>
            @if(request()->anyFilled(['search', 'type']))
                <a href="{{ route('admin.clients.index') }}" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm hover:bg-gray-200">
                    Réinitialiser
                </a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm whitespace-nowrap">
            <thead class="bg-gray-50 text-gray-600 border-b">
                <tr>
                    <th class="px-6 py-4 font-medium">Nom complet</th>
                    <th class="px-6 py-4 font-medium">Type</th>
                    <th class="px-6 py-4 font-medium">Contact</th>
                    <th class="px-6 py-4 font-medium">Email</th>
                    <th class="px-6 py-4 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($clients as $client)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $client->nom_complet }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs {{ $client->type === 'particulier' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($client->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $client->contact }}</td>
                    <td class="px-6 py-4">{{ $client->email ?? '—' }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.clients.show', $client) }}"
                               class="text-gray-500 hover:text-gray-700" title="Voir">
                                👁️
                            </a>
                            <a href="{{ route('admin.clients.edit', $client) }}"
                               class="text-blue-600 hover:text-blue-800" title="Modifier">
                                ✏️
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        Aucun client trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($clients->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $clients->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
