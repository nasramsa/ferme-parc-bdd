@extends('layouts.admin')
@section('title', 'Animaux')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🐄 Animaux</h1>
    @role('admin|superviseur')
    <a href="{{ route('admin.animaux.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un animal
    </a>
    @endrole
</div>

{{-- Filtres --}}
<form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex gap-3 flex-wrap">
    <select name="categorie" class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        <option value="">Toutes catégories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('categorie') == $cat->id ? 'selected' : '' }}>
                {{ $cat->nom }}
            </option>
        @endforeach
    </select>
    <select name="statut" class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        <option value="">Tous statuts</option>
        <option value="disponible" {{ request('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
        <option value="vendu" {{ request('statut') == 'vendu' ? 'selected' : '' }}>Vendu</option>
        <option value="en_soin" {{ request('statut') == 'en_soin' ? 'selected' : '' }}>En soin</option>
        <option value="decede" {{ request('statut') == 'decede' ? 'selected' : '' }}>Décédé</option>
        <option value="sur_commande" {{ request('statut') == 'sur_commande' ? 'selected' : '' }}>Sur commande</option>
    </select>
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Rechercher..."
           class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
    <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">Filtrer</button>
    <a href="{{ route('admin.animaux.index') }}"
       class="text-gray-500 px-3 py-2 text-sm hover:underline">Réinitialiser</a>
</form>

{{-- Tableau --}}
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Espèce</th>
                <th class="px-4 py-3 text-left">Race</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Sexe</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Vitrine</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($animaux as $animal)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $animal->nom ?? '—' }}</td>
                <td class="px-4 py-3">{{ $animal->espece->nom }}</td>
                <td class="px-4 py-3">{{ $animal->race->nom ?? '—' }}</td>
                <td class="px-4 py-3">{{ $animal->categorie->nom }}</td>
                <td class="px-4 py-3">{{ ucfirst($animal->sexe) }}</td>
                <td class="px-4 py-3">
                    @php
                        $couleurs = [
                            'disponible'   => 'bg-green-100 text-green-700',
                            'vendu'        => 'bg-gray-100 text-gray-600',
                            'en_soin'      => 'bg-yellow-100 text-yellow-700',
                            'decede'       => 'bg-red-100 text-red-700',
                            'sur_commande' => 'bg-blue-100 text-blue-700',
                        ];
                        $couleur = $couleurs[$animal->statut] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <span class="px-2 py-0.5 rounded text-xs {{ $couleur }}">
                        {{ ucfirst(str_replace('_', ' ', $animal->statut)) }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    {{ $animal->disponible_vitrine ? '✅' : '❌' }}
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('admin.animaux.show', $animal->id) }}"
                           class="text-blue-600 hover:underline text-xs">Voir</a>
                        @role('admin|superviseur')
                        <a href="{{ route('admin.animaux.edit', $animal->id) }}"
                           class="text-yellow-600 hover:underline text-xs">Modifier</a>
                        @endrole
                        @role('admin')
                        <form method="POST"
                              action="{{ route('admin.animaux.destroy', $animal->id) }}"
                              onsubmit="return confirm('Supprimer cet animal ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline text-xs">
                                Supprimer
                            </button>
                        </form>
                        @endrole
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                    Aucun animal trouvé.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $animaux->withQueryString()->links() }}</div>
</div>

@endsection