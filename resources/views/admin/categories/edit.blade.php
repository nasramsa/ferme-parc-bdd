@extends('layouts.admin')
@section('title', 'Modifier catégorie')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.categories.index') }}"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier — {{ $categorie->nom }}</h1>
</div>

<form method="POST" action="{{ route('admin.categories.update', $categorie) }}"
      class="bg-white rounded-xl shadow p-6 max-w-lg">
    @csrf @method('PUT')

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
            <input type="text" name="nom"
                   value="{{ old('nom', $categorie->nom) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('description', $categorie->description) }}</textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.categories.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection