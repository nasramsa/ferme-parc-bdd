@extends('layouts.admin')
@section('title', 'Utilisateurs')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">⚙️ Utilisateurs</h1>
    <a href="{{ route('admin.users.create') }}"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un utilisateur
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Rôle</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 {{ $user->id === auth()->id() ? 'bg-green-50' : '' }}">
                <td class="px-4 py-3 font-medium">
                    {{ $user->name }}
                    @if($user->id === auth()->id())
                        <span class="text-xs text-green-600 ml-1">(vous)</span>
                    @endif
                </td>
                <td class="px-4 py-3">{{ $user->email }}</td>
                <td class="px-4 py-3">
                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                        {{ $user->getRoleNames()->first() ?? '—' }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.users.show', $user) }}"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <a href="{{ route('admin.users.edit', $user) }}"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Aucun utilisateur.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="p-4">{{ $users->links() }}</div>
</div>

@endsection