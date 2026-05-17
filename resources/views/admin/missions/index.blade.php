@extends('layouts.admin')
@section('title', 'Ordres de mission')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🚗 Ordres de mission</h1>
    <a href="{{ route('admin.missions.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Nouvelle mission
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date prévue</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Destination</th>
                <th class="px-4 py-3 text-left">Responsable</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($missions as $mission)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $mission->date_prevue->format('d/m/Y') }}</td>
                <td class="px-4 py-3">{{ ucfirst(str_replace('_',' ',$mission->type)) }}</td>
                <td class="px-4 py-3 font-medium">{{ $mission->destination }}</td>
                <td class="px-4 py-3">{{ $mission->responsable->name }}</td>
                <td class="px-4 py-3">
                    @php
                        $c = ['planifie'=>'bg-blue-100 text-blue-700','en_cours'=>'bg-yellow-100 text-yellow-700',
                              'effectue'=>'bg-green-100 text-green-700','annule'=>'bg-red-100 text-red-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded text-xs {{ $c[$mission->statut] ?? '' }}">
                        {{ ucfirst($mission->statut) }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.missions.show', $mission) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    @if($mission->statut == 'planifie')
                    <form method="POST" action="{{ route('admin.missions.effectuee', $mission) }}">
                        @csrf @method('PATCH')
                        <button class="text-green-600 hover:underline text-xs">Marquer effectuée</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune mission.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $missions->links() }}</div>
</div>

@endsection