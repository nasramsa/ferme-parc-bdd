@extends('layouts.admin')
@section('title', 'Enregistrer un soin')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.soins.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Enregistrer un soin</h1>
</div>

<form method="POST" action="{{ route('admin.soins.store') }}"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Animal *</label>
            <select name="animal_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                @foreach($animaux as $animal)
                    <option value="{{ $animal->id }}"
                            {{ (old('animal_id') ?? $animalSelectionne) == $animal->id ? 'selected' : '' }}>
                        {{ $animal->nom ?? $animal->espece->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
            <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Type d'intervention *</label>
            <select name="type_intervention" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                <option value="consultation" {{ old('type_intervention') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                <option value="vaccination" {{ old('type_intervention') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                <option value="traitement_medical" {{ old('type_intervention') == 'traitement_medical' ? 'selected' : '' }}>Traitement médical</option>
                <option value="chirurgie" {{ old('type_intervention') == 'chirurgie' ? 'selected' : '' }}>Chirurgie</option>
                <option value="autre" {{ old('type_intervention') == 'autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Produit utilisé</label>
            <input type="text" name="produit_utilise" value="{{ old('produit_utilise') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
            <textarea name="observations" rows="3"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('observations') }}</textarea>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.soins.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 text-sm">
            Annuler
        </a>
    </div>
</form>

@endsection