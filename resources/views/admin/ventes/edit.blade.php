@extends('layouts.admin')
@section('title', 'Modifier paiement vente')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.ventes.show', $vente) }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Ajuster le paiement de la vente</h1>
    <p class="text-xs text-gray-500 mt-1">Facture N° {{ $vente->numeroFacture() }} — Total : {{ number_format($vente->calculerTotal(), 0, ',', ' ') }} FCFA</p>
</div>

<form method="POST" action="{{ route('admin.ventes.update', $vente) }}"
      class="bg-white rounded-xl shadow p-6 max-w-md">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Total de la vente</label>
            <input type="text" value="{{ number_format($vente->calculerTotal(), 0, ',', ' ') }} FCFA" readonly
                   class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-600 font-semibold cursor-not-allowed">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Acompte versé (FCFA) *</label>
            <input type="number" name="acompte" id="acompte" value="{{ old('acompte', $vente->acompte) }}"
                   step="1" min="0" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"
                   oninput="recalculerEdit()">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Reliquat (Solde restant à payer)
                <span class="text-xs text-green-700 bg-green-50 px-2 py-0.5 rounded-full">Calculé auto</span>
            </label>
            <input type="text" id="reliquat_affiche" readonly
                   class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-800 font-bold cursor-not-allowed">
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm font-medium">
            Enregistrer les modifications
        </button>
        <a href="{{ route('admin.ventes.show', $vente) }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

<script>
const totalVente = {{ (float) $vente->calculerTotal() }};

function formatFCFA(n) {
    return Number(n).toLocaleString('fr-FR') + ' FCFA';
}

function recalculerEdit() {
    const acompte = parseFloat(document.getElementById('acompte').value) || 0;
    const reliquat = Math.max(0, totalVente - acompte);
    document.getElementById('reliquat_affiche').value = formatFCFA(reliquat);
}

recalculerEdit();
</script>

@endsection