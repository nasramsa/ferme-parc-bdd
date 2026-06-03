@extends('layouts.admin')
@section('title', 'Messages de contact')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Messages de contact</h1>
    <form method="GET" class="flex gap-2">
        <select name="statut" class="border rounded-lg px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="non_lu" {{ request('statut') == 'non_lu' ? 'selected' : '' }}>Non lus</option>
            <option value="lu" {{ request('statut') == 'lu' ? 'selected' : '' }}>Lus</option>
            <option value="traité" {{ request('statut') == 'traité' ? 'selected' : '' }}>Traités</option>
        </select>
    </form>
</div>

<div class="bg-white rounded-xl shadow divide-y">
    @forelse($messages as $msg)
    <div class="p-4 hover:bg-gray-50 transition border-l-4 {{ $msg->statut === 'non_lu' ? 'border-blue-500' : 'border-gray-200' }}">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <h3 class="font-semibold text-gray-800">{{ $msg->nom }}</h3>
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $msg->statut === 'non_lu' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $msg->statut === 'lu' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $msg->statut === 'traité' ? 'bg-green-100 text-green-700' : '' }}">
                        {{ ucfirst($msg->statut) }}
                    </span>
                </div>
                <p class="text-sm text-gray-600 mb-2">{{ $msg->email }}</p>
                <p class="text-sm text-gray-700 line-clamp-2 mb-2">{{ $msg->message }}</p>
                <p class="text-xs text-gray-400">{{ $msg->created_at->diffForHumans() }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.contact.show', $msg) }}"
                   class="bg-blue-600 text-white px-3 py-1.5 rounded text-xs hover:bg-blue-700">
                    Voir
                </a>
                @role('admin')
                <form method="POST" action="{{ route('admin.contact.destroy', $msg) }}"
                      onsubmit="return confirm('Supprimer ce message ?')" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded text-xs hover:bg-red-700">
                        🗑️
                    </button>
                </form>
                @endrole
            </div>
        </div>
    </div>
    @empty
    <div class="p-8 text-center text-gray-400">
        <p>Aucun message de contact.</p>
    </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $messages->withQueryString()->links() }}
</div>

@endsection
