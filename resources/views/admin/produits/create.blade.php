@extends('layouts.admin')
@section('title', 'Ajouter un produit')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.produits.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Ajouter un produit</h1>
</div>

<form method="POST" action="{{ route('admin.produits.store') }}"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="type" class="w-full border rounded-lg px-3 py-2 text-sm">
                <option value="">Sélectionner...</option>
                <option value="Production">Production</option>
                <option value="Alimentation">Alimentation</option>
                <option value="Matériel">Matériel</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Unité</label>
            <input type="text" name="unite" value="{{ old('unite') }}" placeholder="kg, litres, unités..."
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stock initial</label>
            <input type="number" name="quantite_stock" value="{{ old('quantite_stock', 0) }}" step="0.01" min="0"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte</label>
            <input type="number" name="seuil_alerte" value="{{ old('seuil_alerte', 0) }}" step="0.01" min="0"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prix unitaire (FCFA)</label>
            <input type="number" name="prix" value="{{ old('prix', 0) }}" step="0.01" min="0"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.produits.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection