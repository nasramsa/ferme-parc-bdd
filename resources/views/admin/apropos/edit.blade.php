@extends('layouts.admin')
@section('title', 'Modifier une section À Propos')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.apropos.index') }}"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier une section</h1>
</div>

<form method="POST" action="{{ route('admin.apropos.update', $apropos->id) }}"
      enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
            <input type="text" name="titre" value="{{ old('titre', $apropos->titre) }}" required
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Section (Identifiant) *</label>
            <input type="text" name="section" value="{{ old('section', $apropos->section) }}" required
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contenu *</label>
            <textarea name="contenu" rows="6" required
                      class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('contenu', $apropos->contenu) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Photo d'illustration</label>
            @if($apropos->photo)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $apropos->photo) }}" alt="" class="w-32 h-32 object-cover rounded-lg border">
            </div>
            @endif
            <input type="file" name="photo" accept="image/*"
                   class="w-full border rounded-xl px-3 py-2 text-sm text-gray-500">
            <p class="text-xs text-gray-400 mt-1">Laissez vide pour conserver l'image actuelle.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ordre d'affichage</label>
            <input type="number" name="ordre" value="{{ old('ordre', $apropos->ordre) }}" min="0"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2.5 rounded-xl hover:bg-green-800 text-sm font-medium">
            Mettre à jour
        </button>
        <a href="{{ route('admin.apropos.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-medium">
            Annuler
        </a>
    </div>
</form>

@endsection
