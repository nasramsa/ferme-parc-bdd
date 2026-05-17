@extends('layouts.admin')
@section('title', 'Modifier mission')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.missions.show', $mission) }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier la mission</h1>
</div>

<form method="POST" action="{{ route('admin.missions.update', $mission) }}"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date prévue *</label>
            <input type="date" name="date_prevue"
                   value="{{ old('date_prevue', $mission->date_prevue->format('Y-m-d')) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Destination *</label>
            <input type="text" name="destination"
                   value="{{ old('destination', $mission->destination) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
            <select name="statut" class="w-full border rounded-lg px-3 py-2 text-sm">
                @foreach(['planifie','en_cours','effectue','annule'] as $s)
                    <option value="{{ $s }}" {{ $mission->statut == $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea name="notes" rows="2"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">{{ old('notes', $mission->notes) }}</textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.missions.show', $mission) }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

@endsection