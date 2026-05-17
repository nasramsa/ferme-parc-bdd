@extends('layouts.admin')
@section('title', 'Modifier demande')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.demandes.show', $demande) }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier la demande</h1>
</div>

<form method="POST" action="{{ route('admin.demandes.update', $demande) }}"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf @method('PUT')

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
            <select name="statut" class="w-full border rounded-lg px-3 py-2 text-sm">
                @foreach(['recue','en_cours','traitee','cloturee'] as $s)
                    <option value="{{ $s }}" {{ $demande->statut == $s ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_',' ',$s)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes internes</label>
            <textarea name="notes" rows="3"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('notes', $demande->notes) }}</textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.demandes.show', $demande) }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection