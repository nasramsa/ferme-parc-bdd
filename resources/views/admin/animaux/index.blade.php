@extends('layouts.admin')
@section('title', 'Animaux')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Animaux</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $animaux->total() }} animal(s) enregistré(s)</p>
    </div>
    @role('admin|superviseur')
    <a href="{{ route('admin.animaux.create') }}"
       class="inline-flex items-center gap-2 bg-green-700 text-white px-5 py-2.5
              rounded-xl hover:bg-green-800 text-sm font-medium transition shadow-sm">
        + Ajouter un animal
    </a>
    @endrole
</div>

{{-- Filtres --}}
<form method="GET"
      class="bg-white rounded-2xl shadow p-4 mb-6 flex gap-3 flex-wrap items-center">
    <select name="categorie"
            class="border border-gray-200 rounded-xl px-3 py-2 text-sm
                   focus:ring-2 focus:ring-green-500 bg-white">
        <option value="">Toutes catégories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                    {{ request('categorie') == $cat->id ? 'selected' : '' }}>
                {{ $cat->nom }}
            </option>
        @endforeach
    </select>
    <select name="statut"
            class="border border-gray-200 rounded-xl px-3 py-2 text-sm
                   focus:ring-2 focus:ring-green-500 bg-white">
        <option value="">Tous statuts</option>
        @foreach(['disponible','vendu','en_soin','decede','sur_commande'] as $s)
        <option value="{{ $s }}" {{ request('statut') == $s ? 'selected' : '' }}>
            {{ ucfirst(str_replace('_',' ',$s)) }}
        </option>
        @endforeach
    </select>
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Rechercher..."
           class="border border-gray-200 rounded-xl px-3 py-2 text-sm
                  focus:ring-2 focus:ring-green-500 flex-1 min-w-40">
    <button type="submit"
            class="bg-green-700 text-white px-4 py-2 rounded-xl text-sm
                   font-medium hover:bg-green-800 transition">
        Filtrer
    </button>
    @if(request()->hasAny(['categorie','statut','search']))
    <a href="{{ route('admin.animaux.index') }}"
       class="text-gray-400 text-sm hover:text-gray-600">
        Réinitialiser
    </a>
    @endif
</form>

{{-- Tableau --}}
<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-green-800 text-white text-xs uppercase tracking-wide">
                <th class="px-4 py-3 text-left">Photo</th>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Espèce</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Sexe</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Vitrine</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($animaux as $animal)
            @php
                $photo = $animal->medias
                    ->where('type','photo')
                    ->where('est_principale', true)
                    ->first()
                    ?? $animal->medias->where('type','photo')->first();

                $couleurs = [
                    'disponible'   => 'bg-green-100 text-green-700',
                    'vendu'        => 'bg-gray-100 text-gray-500',
                    'en_soin'      => 'bg-yellow-100 text-yellow-700',
                    'decede'       => 'bg-red-100 text-red-700',
                    'sur_commande' => 'bg-blue-100 text-blue-700',
                ];
            @endphp
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">
                    @if($photo)
                        <img src="{{ $photo->getUrl() }}"
                             alt=""
                             class="w-12 h-12 rounded-xl object-cover">
                    @else
                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center
                                    justify-center text-gray-300 text-lg">
                            📷
                        </div>
                    @endif
                </td>
                <td class="px-4 py-3 font-semibold text-gray-800">
                    {{ $animal->nom ?? '—' }}
                </td>
                <td class="px-4 py-3 text-gray-600">{{ $animal->espece->nom }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $animal->categorie->nom }}</td>
                <td class="px-4 py-3 text-gray-600">{{ ucfirst($animal->sexe) }}</td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $couleurs[$animal->statut] ?? 'bg-gray-100 text-gray-500' }}">
                        {{ ucfirst(str_replace('_', ' ', $animal->statut)) }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <span class="{{ $animal->disponible_vitrine ? 'text-green-600' : 'text-gray-300' }}">
                        {{ $animal->disponible_vitrine ? '✅' : '❌' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-1.5">
                        <a href="{{ route('admin.animaux.show', $animal->id) }}"
                           class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700
                                  rounded-lg text-xs font-medium hover:bg-blue-100 transition">
                            Voir
                        </a>
                        @role('admin|superviseur')
                        <a href="{{ route('admin.animaux.edit', $animal->id) }}"
                           class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700
                                  rounded-lg text-xs font-medium hover:bg-amber-100 transition">
                            Modifier
                        </a>
                        @endrole
                        @role('admin')
                        <form method="POST"
                              action="{{ route('admin.animaux.destroy', $animal->id) }}"
                              onsubmit="return confirm('Supprimer cet animal ?')"
                              class="inline">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center px-2.5 py-1.5 bg-red-50
                                           text-red-700 rounded-lg text-xs font-medium
                                           hover:bg-red-100 transition">
                                Supprimer
                            </button>
                        </form>
                        @endrole
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-16 text-center">
                    <p class="text-gray-400 text-sm">Aucun animal trouvé.</p>
                    @role('admin|superviseur')
                    <a href="{{ route('admin.animaux.create') }}"
                       class="inline-block mt-3 bg-green-700 text-white px-4 py-2
                              rounded-xl text-sm hover:bg-green-800 transition">
                        + Ajouter le premier animal
                    </a>
                    @endrole
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4 border-t border-gray-100">
        {{ $animaux->withQueryString()->links() }}
    </div>
</div>

@endsection