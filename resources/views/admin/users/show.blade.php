@extends('layouts.admin')
@section('title', 'Profil utilisateur')

@section('content')

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="{{ route('admin.users.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $user->name }}</h1>
        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
            {{ $user->getRoleNames()->first() ?? '—' }}
        </span>
    </div>
    <a href="{{ route('admin.users.edit', $user) }}"
       class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600">
        ✏️ Modifier
    </a>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-md">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Nom</dt><dd class="font-medium">{{ $user->name }}</dd></div>
        <div><dt class="text-gray-500">Email</dt><dd class="font-medium">{{ $user->email }}</dd></div>
        <div><dt class="text-gray-500">Rôle</dt>
             <dd><span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                 {{ $user->getRoleNames()->first() ?? '—' }}
             </span></dd>
        </div>
        <div><dt class="text-gray-500">Membre depuis</dt>
             <dd class="font-medium">{{ $user->created_at->format('d/m/Y') }}</dd></div>
    </dl>
</div>

@endsection