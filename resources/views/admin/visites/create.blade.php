@extends('layouts.admin')
@section('title', 'Nouvelle visite')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.visites.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Enregistrer une demande de visite</h1>
</div>

<form method="POST" action="{{ route('admin.visites.store') }}"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom du groupe *</label>
            <input type="text" name="nom_groupe" value="{{ old('nom_groupe') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type de visiteur *</label>
            <select name="type_visiteur" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                @foreach(['scolaire','famille','groupe','formation','entreprise'] as $t)
                    <option value="{{ $t }}" {{ old('type_visiteur') == $t ? 'selected' : '' }}>
                        {{ ucfirst($t) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date souhaitée *</label>
            <input type="date" name="date" value="{{ old('date') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de personnes *</label>
            <input type="number" name="nombre_personnes" value="{{ old('nombre_personnes') }}" min="1" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email de contact</label>
            <input type="email" name="email_contact" value="{{ old('email_contact') }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.visites.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection