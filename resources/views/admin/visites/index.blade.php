@extends('layouts.admin')
@section('title', 'Visites')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🗓️ Visites</h1>
    <div class="flex gap-2">
        <a href="{{ route('admin.visites.planning.pdf') }}"
           class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-800">
            📄 Planning PDF
        </a>
        <a href="{{ route('admin.visites.create') }}"
           class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
            + Nouvelle visite
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Groupe</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Personnes</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($visites as $visite)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $visite->nom_groupe }}</td>
                <td class="px-4 py-3">{{ ucfirst($visite->type_visiteur) }}</td>
                <td class="px-4 py-3">{{ $visite->date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">{{ $visite->nombre_personnes }}</td>
                <td class="px-4 py-3">
                    @php
                        $c = ['en_attente'=>'bg-yellow-100 text-yellow-700','confirmee'=>'bg-green-100 text-green-700',
                              'effectuee'=>'bg-blue-100 text-blue-700','annulee'=>'bg-red-100 text-red-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded text-xs {{ $c[$visite->statut] ?? '' }}">
                        {{ ucfirst(str_replace('_', ' ', $visite->statut)) }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2 flex-wrap">
                    <a href="{{ route('admin.visites.show', $visite) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    @role('admin')
                    @if($visite->statut == 'en_attente')
                    <form method="POST" action="{{ route('admin.visites.confirmer', $visite) }}">
                        @csrf @method('PATCH')
                        <button class="text-green-600 hover:underline text-xs">Confirmer</button>
                    </form>
                    @endif
                    @if(in_array($visite->statut, ['en_attente','confirmee']))
                    <form method="POST" action="{{ route('admin.visites.annuler', $visite) }}">
                        @csrf @method('PATCH')
                        <button class="text-red-600 hover:underline text-xs">Annuler</button>
                    </form>
                    @endif
                    @endrole
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune visite.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $visites->links() }}</div>
</div>

@endsection