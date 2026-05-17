@extends('layouts.admin')
@section('title', 'Détail mission')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.missions.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Mission — {{ $mission->destination }}</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium">{{ ucfirst(str_replace('_',' ',$mission->type)) }}</dd></div>
        <div><dt class="text-gray-500">Date prévue</dt><dd class="font-medium">{{ $mission->date_prevue->format('d/m/Y') }}</dd></div>
        <div><dt class="text-gray-500">Départ</dt><dd class="font-medium">{{ $mission->lieu_depart ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Destination</dt><dd class="font-medium">{{ $mission->destination }}</dd></div>
        <div><dt class="text-gray-500">Responsable</dt><dd class="font-medium">{{ $mission->responsable->name }}</dd></div>
        <div><dt class="text-gray-500">Animal</dt><dd class="font-medium">{{ $mission->animal?->nom ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Statut</dt>
            <dd><span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700">
                {{ ucfirst($mission->statut) }}
            </span></dd>
        </div>
        @if($mission->demande)
        <div><dt class="text-gray-500">Demande liée</dt>
             <dd><a href="{{ route('admin.demandes.show', $mission->demande) }}"
                    class="text-blue-600 hover:underline">
                 #{{ $mission->demande->id }} — {{ $mission->demande->client->nom }}
             </a></dd>
        </div>
        @endif
        <div class="col-span-2"><dt class="text-gray-500">Notes</dt><dd class="font-medium">{{ $mission->notes ?? '—' }}</dd></div>
    </dl>

    <div class="mt-6 flex gap-3">
        @if($mission->statut == 'planifie')
        <form method="POST" action="{{ route('admin.missions.effectuee', $mission) }}">
            @csrf @method('PATCH')
            <button class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
                ✅ Marquer effectuée
            </button>
        </form>
        @endif
        <a href="{{ route('admin.missions.edit', $mission) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600">
            ✏️ Modifier
        </a>
    </div>
</div>

@endsection