@extends('layouts.admin')
@section('title', 'Notifications')

@section('content')

<h1 class="text-2xl font-bold text-gray-800 mb-6">Notifications</h1>

<div class="bg-white rounded-xl shadow divide-y max-w-3xl">
    @forelse($notifications as $notif)
    <div class="px-6 py-4 flex justify-between items-start
                {{ $notif->read_at ? 'opacity-60' : 'bg-green-50' }}">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 mt-1">
                @if($notif->read_at)
                    <div class="w-2 h-2 rounded-full bg-gray-300 mt-1.5"></div>
                @else
                    <div class="w-3 h-3 rounded-full bg-green-500 mt-1"></div>
                @endif
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800">
                    {{ $notif->data['message'] ?? 'Nouvelle notification' }}
                </p>
                @if(isset($notif->data['date']))
                    <p class="text-xs text-gray-500 mt-0.5">Date : {{ $notif->data['date'] }}</p>
                @endif
                <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
            </div>
        </div>
        @if(isset($notif->data['visite_id']))
        <a href="{{ route('admin.visites.show', $notif->data['visite_id']) }}"
           class="text-blue-600 text-xs hover:underline ml-4 shrink-0 mt-1">
            Voir la visite →
        </a>
        @endif
    </div>
    @empty
    <div class="px-6 py-12 text-center text-gray-400">
        <div class="w-8 h-8 rounded-full bg-gray-200 mx-auto mb-2"></div>
        <p class="text-sm">Aucune notification.</p>
    </div>
    @endforelse
</div>

<div class="mt-4 max-w-3xl">{{ $notifications->links() }}</div>

@endsection