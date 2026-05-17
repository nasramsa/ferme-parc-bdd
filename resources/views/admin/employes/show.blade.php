@extends('layouts.admin')
@section('title', 'Fiche employé')

@section('content')

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="{{ route('admin.employes.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            {{ $employe->nom }} {{ $employe->prenom }}
        </h1>
        <p class="text-gray-500 text-sm">{{ $employe->role }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.employes.edit', $employe) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600">
            ✏️ Modifier
        </a>
        <form method="POST" action="{{ route('admin.employes.destroy', $employe) }}"
              onsubmit="return confirm('Supprimer cet employé ?')">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">
                🗑️ Supprimer
            </button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-md">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Nom complet</dt>
             <dd class="font-medium">{{ $employe->nom }} {{ $employe->prenom }}</dd></div>
        <div><dt class="text-gray-500">Poste</dt>
             <dd class="font-medium">{{ $employe->role }}</dd></div>
        <div><dt class="text-gray-500">Contact</dt>
             <dd class="font-medium">{{ $employe->contact ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Compte système</dt>
             <dd class="font-medium">
                 @if($employe->user)
                     {{ $employe->user->name }}<br>
                     <span class="text-xs text-gray-400">{{ $employe->user->email }}</span>
                 @else
                     <span class="text-gray-400">Aucun compte lié</span>
                 @endif
             </dd>
        </div>
    </dl>
</div>

@endsection