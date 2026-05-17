@extends('layouts.admin')
@section('title', 'Modifier vente')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.ventes.show', $vente) }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier la vente</h1>
    <p class="text-xs text-gray-400 mt-1">Seul le prix peut être corrigé après enregistrement.</p>
</div>

<form method="POST" action="{{ route('admin.ventes.update', $vente) }}"
      class="bg-white rounded-xl shadow p-6 max-w-sm">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Prix unitaire (FCFA) *</label>
        <input type="number" name="prix" value="{{ old('prix', $vente->prix) }}"
               step="0.01" min="0" required
               class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.ventes.show', $vente) }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection