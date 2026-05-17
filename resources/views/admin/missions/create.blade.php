@extends('layouts.admin')
@section('title', 'Nouvelle mission')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.missions.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Créer un ordre de mission</h1>
</div>

<form method="POST" action="{{ route('admin.missions.store') }}"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
            <select name="type" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                @foreach(['livraison_animal','recuperation_aeroport','deplacement_admin','autre'] as $t)
                    <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$t)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date prévue *</label>
            <input type="date" name="date_prevue" value="{{ old('date_prevue') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu de départ</label>
            <input type="text" name="lieu_depart" value="{{ old('lieu_depart', 'Bayakh, Ferme Parc BDD') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Destination *</label>
            <input type="text" name="destination" value="{{ old('destination') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Responsable *</label>
            <select name="responsable_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                @foreach($admins as $admin)
                    <option value="{{ $admin->id }}" {{ old('responsable_id') == $admin->id ? 'selected' : '' }}>
                        {{ $admin->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Animal concerné</label>
            <select name="animal_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Aucun</option>
                @foreach($animaux as $animal)
                    <option value="{{ $animal->id }}" {{ old('animal_id') == $animal->id ? 'selected' : '' }}>
                        {{ $animal->nom ?? $animal->espece->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Demande liée</label>
            <select name="demande_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Aucune</option>
                @foreach($demandes as $demande)
                    <option value="{{ $demande->id }}"
                            {{ (old('demande_id') ?? $demandeId) == $demande->id ? 'selected' : '' }}>
                        #{{ $demande->id }} — {{ $demande->client->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea name="notes" rows="2"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Créer la mission
        </button>
        <a href="{{ route('admin.missions.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection