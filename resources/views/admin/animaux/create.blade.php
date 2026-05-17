@extends('layouts.admin')
@section('title', 'Ajouter un animal')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.animaux.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Ajouter un animal</h1>
</div>

<form method="POST" action="{{ route('admin.animaux.store') }}"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom (optionnel)</label>
            <input type="text" name="nom" value="{{ old('nom') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
            <select name="categorie_id" id="categorie_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('categorie_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Espèce *</label>
            <select name="espece_id" id="espece_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner une catégorie d'abord</option>
                @foreach($especes as $espece)
                    <option value="{{ $espece->id }}"
                            data-categorie="{{ $espece->categorie_id }}"
                            {{ old('espece_id') == $espece->id ? 'selected' : '' }}>
                        {{ $espece->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Race (optionnel)</label>
            <select name="race_id" id="race_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner une espèce d'abord</option>
                @foreach($especes as $espece)
                    @foreach($espece->races as $race)
                        <option value="{{ $race->id }}"
                                data-espece="{{ $race->espece_id }}"
                                {{ old('race_id') == $race->id ? 'selected' : '' }}>
                            {{ $race->nom }}
                        </option>
                    @endforeach
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sexe *</label>
            <select name="sexe" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                <option value="male" {{ old('sexe') == 'male' ? 'selected' : '' }}>Mâle</option>
                <option value="femelle" {{ old('sexe') == 'femelle' ? 'selected' : '' }}>Femelle</option>
                <option value="inconnu" {{ old('sexe') == 'inconnu' ? 'selected' : '' }}>Inconnu</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'entrée *</label>
            <input type="date" name="date_entree" value="{{ old('date_entree') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pays d'origine</label>
            <input type="text" name="pays_origine" value="{{ old('pays_origine') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="flex items-center gap-2 mt-4">
            <input type="checkbox" name="disponible_vitrine" value="1" id="vitrine"
                   {{ old('disponible_vitrine') ? 'checked' : '' }}
                   class="rounded border-gray-300 text-green-600">
            <label for="vitrine" class="text-sm text-gray-700">Publier sur la vitrine publique</label>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.animaux.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 text-sm">
            Annuler
        </a>
    </div>
</form>

{{-- Script selects dépendants Catégorie → Espèce → Race --}}
<script>
document.getElementById('categorie_id').addEventListener('change', function () {
    const categorieId = this.value;
    const especeSelect = document.getElementById('espece_id');
    const raceSelect   = document.getElementById('race_id');

    // Filtre les espèces selon la catégorie
    Array.from(especeSelect.options).forEach(opt => {
        opt.hidden = opt.value && opt.dataset.categorie !== categorieId;
    });
    especeSelect.value = '';
    raceSelect.innerHTML = '<option value="">Sélectionner une espèce d\'abord</option>';
});

document.getElementById('espece_id').addEventListener('change', function () {
    const especeId = this.value;
    const raceSelect = document.getElementById('race_id');

    // Filtre les races selon l'espèce
    Array.from(raceSelect.options).forEach(opt => {
        opt.hidden = opt.value && opt.dataset.espece !== especeId;
    });
    raceSelect.value = '';
});
</script>

@endsection