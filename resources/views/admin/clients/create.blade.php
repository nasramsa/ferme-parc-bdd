@extends('layouts.admin')
@section('title', 'Ajouter un client')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Nouveau client</h1>
</div>

<form method="POST" action="{{ route('admin.clients.store') }}"
      class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    @csrf

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom (ou Raison sociale) *</label>
            <input type="text" name="nom" value="{{ old('nom') }}" required
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contact (Téléphone)</label>
            <input type="text" name="contact" value="{{ old('contact') }}"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="ex: client@gmail.com"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse / Ville</label>
            <input type="text" name="adresse" value="{{ old('adresse') }}"
                   placeholder="ex: Dakar, Thiès, Mbour..."
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Type de client *</label>
            <select name="type" required
                    class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="particulier" {{ old('type') == 'particulier' ? 'selected' : '' }}>Particulier</option>
                <option value="professionnel" {{ old('type') == 'professionnel' ? 'selected' : '' }}>Professionnel</option>
                <option value="etablissement" {{ old('type') == 'etablissement' ? 'selected' : '' }}>Établissement</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes internes</label>
            <textarea name="notes" rows="3"
                      class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2.5 rounded-xl hover:bg-green-800 text-sm font-medium transition">
            Enregistrer le client
        </button>
        <a href="{{ route('admin.clients.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-medium">
            Annuler
        </a>
    </div>
</form>

@endsection
