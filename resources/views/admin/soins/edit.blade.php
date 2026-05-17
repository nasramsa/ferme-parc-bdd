@extends('layouts.admin')
@section('title', 'Modifier un soin')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.soins.show', $soin) }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier le soin</h1>
</div>

<form method="POST" action="{{ route('admin.soins.update', $soin) }}"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
            <input type="date" name="date" value="{{ old('date', $soin->date->format('Y-m-d')) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type d'intervention *</label>
            <select name="type_intervention" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                @foreach(['consultation','vaccination','traitement_medical','chirurgie','autre'] as $t)
                    <option value="{{ $t }}" {{ $soin->type_intervention == $t ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $t)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Produit utilisé</label>
            <input type="text" name="produit_utilise"
                   value="{{ old('produit_utilise', $soin->produit_utilise) }}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
            <textarea name="observations" rows="3"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('observations', $soin->observations) }}</textarea>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.soins.show', $soin) }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 text-sm">
            Annuler
        </a>
    </div>
</form>

@endsection