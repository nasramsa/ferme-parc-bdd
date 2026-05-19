@extends('layouts.admin')
@section('title', 'Profil utilisateur')

@section('content')

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="{{ route('admin.users.index') }}"
           class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $user->name }}</h1>
    </div>
    <a href="{{ route('admin.users.edit', $user) }}"
       class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600">
        ✏️ Modifier
    </a>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-md">

    {{-- Photo de profil --}}
    <div class="flex items-center gap-6 mb-6 pb-6 border-b">
        <div class="w-20 h-20 rounded-full overflow-hidden bg-green-100 flex items-center justify-center text-4xl">
            @if($user->photo)
                <img src="{{ Storage::url($user->photo) }}"
                     alt="{{ $user->name }}"
                     class="w-full h-full object-cover">
            @else
                👤
            @endif
        </div>
        <div>
            <p class="font-bold text-lg text-gray-800">{{ $user->name }}</p>
            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                {{ $user->getRoleNames()->first() ?? '—' }}
            </span>
        </div>
    </div>

    <dl class="space-y-3 text-sm">
        <div class="flex justify-between">
            <dt class="text-gray-500">Email</dt>
            <dd class="font-medium">{{ $user->email }}</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-gray-500">Rôle</dt>
            <dd class="font-medium">{{ ucfirst($user->getRoleNames()->first()) }}</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-gray-500">Membre depuis</dt>
            <dd class="font-medium">{{ $user->created_at->format('d/m/Y') }}</dd>
        </div>
    </dl>

    @if(auth()->id() !== $user->id)
    <div class="mt-6 pt-4 border-t">
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
              onsubmit="return confirm('Supprimer cet utilisateur ?')">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">
                🗑️ Supprimer
            </button>
        </form>
    </div>
    @endif

</div>

@endsection