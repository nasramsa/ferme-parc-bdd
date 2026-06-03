@extends('layouts.admin')
@section('title', 'Message de contact')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.contact.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow p-6">
            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-1">De</p>
                <p class="text-2xl font-semibold text-gray-800">{{ $message->nom }}</p>
                <p class="text-gray-600">{{ $message->email }}</p>
            </div>

            <hr class="my-6">

            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-2">Message</p>
                <div class="bg-gray-50 p-4 rounded-lg text-gray-800 whitespace-pre-wrap">
                    {{ $message->message }}
                </div>
            </div>

            <hr class="my-6">

            <div class="flex gap-3">
                @if($message->statut !== 'traité')
                <form method="POST" action="{{ route('admin.contact.processed', $message) }}" class="inline">
                    @csrf @method('PATCH')
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">
                        Marquer comme traité
                    </button>
                </form>
                @endif

                <form method="POST" action="{{ route('admin.contact.destroy', $message) }}"
                      onsubmit="return confirm('Supprimer ce message ?')" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-gray-500 mb-1">Statut</p>
            <p class="text-lg font-semibold mb-4
                {{ $message->statut === 'non_lu' ? 'text-blue-700' : '' }}
                {{ $message->statut === 'lu' ? 'text-yellow-700' : '' }}
                {{ $message->statut === 'traité' ? 'text-green-700' : '' }}">
                {{ ucfirst($message->statut) }}
            </p>

            <hr class="my-4">

            <p class="text-sm text-gray-500 mb-1">Reçu le</p>
            <p class="text-gray-800">{{ $message->created_at->format('d/m/Y à H:i') }}</p>
        </div>
    </div>
</div>

@endsection
