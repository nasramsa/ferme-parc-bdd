@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
    <p class="text-gray-500 text-sm mt-1">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
</div>

{{-- Stats animaux — tout le monde --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500">
        <p class="text-xs text-gray-500 mb-1">Total animaux</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['total_animaux'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
        <p class="text-xs text-gray-500 mb-1">Disponibles</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['animaux_disponibles'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-yellow-500">
        <p class="text-xs text-gray-500 mb-1">En soin</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['animaux_en_soin'] }}</p>
    </div>
</div>

{{-- Stats admin et superviseur uniquement --}}
@role('admin|superviseur')
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-purple-500">
        <p class="text-xs text-gray-500 mb-1">Ventes du mois</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['ventes_du_mois'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-orange-500">
        <p class="text-xs text-gray-500 mb-1">Visites à venir</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['visites_a_venir'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-4 border-l-4 border-red-500">
        <p class="text-xs text-gray-500 mb-1">Demandes en attente</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['demandes_en_attente'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    @if($alertesStock->count() > 0)
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-red-600 mb-4">⚠️ Alertes stock bas</h2>
        <div class="space-y-3">
            @foreach($alertesStock as $produit)
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-700">{{ $produit->nom }}</span>
                <span class="text-red-600 font-medium">
                    {{ $produit->quantite_stock }} {{ $produit->unite }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">🗓️ Prochaines visites</h2>
            <a href="{{ route('admin.visites.index') }}" class="text-green-700 text-xs hover:underline">Voir tout →</a>
        </div>
        @forelse($prochainesVisites as $visite)
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <div>
                <p class="font-medium">{{ $visite->nom_groupe }}</p>
                <p class="text-xs text-gray-400">{{ $visite->nombre_personnes }} personnes</p>
            </div>
            <span class="text-gray-500 text-xs">{{ $visite->date->format('d/m/Y') }}</span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune visite confirmée.</p>
        @endforelse
    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">💰 Dernières ventes</h2>
            <a href="{{ route('admin.ventes.index') }}" class="text-green-700 text-xs hover:underline">Voir tout →</a>
        </div>
        @forelse($ventesRecentes as $vente)
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <span class="text-gray-700">{{ $vente->animal?->nom ?? $vente->produit?->nom ?? '—' }}</span>
            <span class="text-green-700 font-medium">
                {{ number_format($vente->prix * $vente->quantite, 0, ',', ' ') }} FCFA
            </span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune vente récente.</p>
        @endforelse
    </div>

    @role('admin')
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">🚗 Missions planifiées</h2>
            <a href="{{ route('admin.missions.index') }}" class="text-green-700 text-xs hover:underline">Voir tout →</a>
        </div>
        @forelse($prochainsMissions as $mission)
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <div>
                <p class="font-medium">{{ $mission->destination }}</p>
                <p class="text-xs text-gray-400">{{ $mission->responsable->name }}</p>
            </div>
            <span class="text-gray-500 text-xs">{{ $mission->date_prevue->format('d/m/Y') }}</span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune mission planifiée.</p>
        @endforelse
    </div>
    @endrole

</div>
@endrole

{{-- Vétérinaire uniquement --}}
@role('veterinaire')
<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <h2 class="text-base font-semibold text-gray-800 mb-4">🩺 Derniers soins enregistrés</h2>
    @forelse(\App\Models\Soin::with('animal.espece')->latest()->take(8)->get() as $soin)
    <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
        <div>
            <p class="font-medium">{{ $soin->animal->nom ?? $soin->animal->espece->nom ?? '—' }}</p>
            <p class="text-xs text-gray-400">{{ ucfirst(str_replace('_',' ',$soin->type_intervention)) }}</p>
        </div>
        <span class="text-gray-400 text-xs">{{ $soin->date->format('d/m/Y') }}</span>
    </div>
    @empty
    <p class="text-gray-400 text-sm">Aucun soin récent.</p>
    @endforelse
    <div class="mt-4">
        <a href="{{ route('admin.soins.create') }}"
           class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
            + Enregistrer un soin
        </a>
    </div>
</div>
@endrole

@endsection