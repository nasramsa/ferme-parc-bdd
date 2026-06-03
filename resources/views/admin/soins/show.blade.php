@extends('layouts.admin')
@section('title', 'Détail soin')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.soins.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Détail du soin</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Animal</dt>
             <dd class="font-medium">{{ $soin->animal->nom ?? $soin->animal->espece->nom }}</dd></div>
        <div><dt class="text-gray-500">Date</dt>
             <dd class="font-medium">{{ $soin->date->format('d/m/Y') }}</dd></div>
        <div><dt class="text-gray-500">Type</dt>
             <dd class="font-medium">{{ ucfirst(str_replace('_', ' ', $soin->type_intervention)) }}</dd></div>
        <div><dt class="text-gray-500">Produit utilisé</dt>
             <dd class="font-medium">{{ $soin->produit_utilise ?? '—' }}</dd></div>
        <div class="col-span-2"><dt class="text-gray-500">Observations</dt>
             <dd class="font-medium">{{ $soin->observations ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Enregistré par</dt>
             <dd class="font-medium">{{ $soin->user->name }}</dd></div>
    </dl>

    <div class="mt-6 flex gap-3">
        <a href="{{ route('admin.soins.edit', $soin) }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                  hover:bg-blue-700 hover:shadow-lg transition duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Modifier
        </a>
    </div>
</div>

@endsection