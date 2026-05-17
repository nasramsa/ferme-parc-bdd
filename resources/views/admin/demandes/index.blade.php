@extends('layouts.admin')
@section('title', 'Demandes')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📋 Demandes</h1>
    <a href="{{ route('admin.demandes.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Nouvelle demande
    </a>
</div>

<form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex gap-3">
    <select name="statut" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Tous statuts</option>
        @foreach(['recue','en_cours','traitee','cloturee'] as $s)
            <option value="{{ $s }}" {{ request('statut') == $s ? 'selected' : '' }}>
                {{ ucfirst(str_replace('_',' ',$s)) }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">Filtrer</button>
    <a href="{{ route('admin.demandes.index') }}" class="text-gray-500 px-3 py-2 text-sm hover:underline">Réinitialiser</a>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Client</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Mission</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($demandes as $demande)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $demande->date_reception->format('d/m/Y') }}</td>
                <td class="px-4 py-3 font-medium">{{ $demande->client->nom }}</td>
                <td class="px-4 py-3">{{ ucfirst(str_replace('_',' ',$demande->type)) }}</td>
                <td class="px-4 py-3">
                    @php
                        $c = ['recue'=>'bg-yellow-100 text-yellow-700','en_cours'=>'bg-blue-100 text-blue-700',
                              'traitee'=>'bg-green-100 text-green-700','cloturee'=>'bg-gray-100 text-gray-600'];
                    @endphp
                    <span class="px-2 py-0.5 rounded text-xs {{ $c[$demande->statut] ?? '' }}">
                        {{ ucfirst(str_replace('_',' ',$demande->statut)) }}
                    </span>
                </td>
                <td class="px-4 py-3">{{ $demande->ordreMission ? '✅' : '—' }}</td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.demandes.show', $demande) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $demandes->links() }}</div>
</div>

@endsection