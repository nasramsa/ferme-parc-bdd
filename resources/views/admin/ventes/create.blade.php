@extends('layouts.admin')
@section('title', 'Enregistrer une vente')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.ventes.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Enregistrer une vente</h1>
</div>

<form method="POST" action="{{ route('admin.ventes.store') }}"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
            <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type de vente *</label>
            <select name="type_vente" id="type_vente" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="animal" {{ old('type_vente') == 'animal' ? 'selected' : '' }}>Animal</option>
                <option value="produit" {{ old('type_vente') == 'produit' ? 'selected' : '' }}>Produit</option>
            </select>
        </div>

        <div id="champ-animal">
            <label class="block text-sm font-medium text-gray-700 mb-1">Animal</label>
            <select name="animal_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                @foreach($animaux as $animal)
                    <option value="{{ $animal->id }}" {{ old('animal_id') == $animal->id ? 'selected' : '' }}>
                        {{ $animal->nom ?? $animal->espece->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="champ-produit" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
            <select name="produit_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                @foreach($produits as $produit)
                    <option value="{{ $produit->id }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>
                        {{ $produit->nom }} ({{ $produit->quantite_stock }} {{ $produit->unite }} dispo)
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
            <select name="client_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Client anonyme</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                        {{ $client->nom }} {{ $client->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantité *</label>
            <input type="number" name="quantite" value="{{ old('quantite', 1) }}" step="0.01" min="0.01" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prix unitaire (FCFA) *</label>
            <input type="number" name="prix" value="{{ old('prix') }}" step="0.01" min="0" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer la vente
        </button>
        <a href="{{ route('admin.ventes.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

<script>
document.getElementById('type_vente').addEventListener('change', function () {
    const isAnimal = this.value === 'animal';
    document.getElementById('champ-animal').classList.toggle('hidden', !isAnimal);
    document.getElementById('champ-produit').classList.toggle('hidden', isAnimal);
});
</script>

@endsection