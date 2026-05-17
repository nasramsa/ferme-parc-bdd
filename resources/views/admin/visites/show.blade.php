@extends('layouts.admin')
@section('title', 'Détail visite')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.visites.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $visite->nom_groupe }}</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium">{{ ucfirst($visite->type_visiteur) }}</dd></div>
        <div><dt class="text-gray-500">Date</dt><dd class="font-medium">{{ $visite->date->format('d/m/Y') }}</dd></div>
        <div><dt class="text-gray-500">Personnes</dt><dd class="font-medium">{{ $visite->nombre_personnes }}</dd></div>
        <div><dt class="text-gray-500">Email</dt><dd class="font-medium">{{ $visite->email_contact ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Statut</dt>
            <dd><span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">
                {{ ucfirst(str_replace('_',' ',$visite->statut)) }}
            </span></dd>
        </div>
        <div><dt class="text-gray-500">Enregistré par</dt><dd class="font-medium">{{ $visite->user->name }}</dd></div>
    </dl>

    @role('admin')
    <div class="mt-6 flex gap-3 flex-wrap">
        @if($visite->statut == 'en_attente')
        <form method="POST" action="{{ route('admin.visites.confirmer', $visite) }}">
            @csrf @method('PATCH')
            <button class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
                ✅ Confirmer
            </button>
        </form>
        @endif
        @if($visite->statut == 'confirmee')
        <form method="POST" action="{{ route('admin.visites.effectuee', $visite) }}">
            @csrf @method('PATCH')
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                ✔️ Marquer effectuée
            </button>
        </form>
        @endif
        @if(in_array($visite->statut, ['en_attente','confirmee']))
        <form method="POST" action="{{ route('admin.visites.annuler', $visite) }}">
            @csrf @method('PATCH')
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">
                ❌ Annuler
            </button>
        </form>
        @endif
    </div>
    @endrole
</div>

@endsection