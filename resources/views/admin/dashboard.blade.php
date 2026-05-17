@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
    <p class="text-gray-500 text-sm mt-1">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
</div>

{{-- Cartes statistiques --}}
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    @php
        $cartes = [
            ['label' => 'Total animaux',      'val' => $stats['total_animaux'],       'color' => 'green'],
            ['label' => 'Disponibles',         'val' => $stats['animaux_disponibles'], 'color' => 'blue'],
            ['label' => 'En soin',             'val' => $stats['animaux_en_soin'],     'color' => 'yellow'],
            ['label' => 'Ventes du mois',      'val' => $stats['ventes_du_mois'],      'color' => 'purple'],
            ['label' => 'Visites à venir',     'val' => $stats['visites_a_venir'],     'color' => 'orange'],
            ['label' => 'Demandes en attente', 'val' => $stats['demandes_en_attente'], 'color' => 'red'],
        ];
        $borders = ['green'=>'border-green-500','blue'=>'border-blue-500','yellow'=>'border-yellow-500',
                    'purple'=>'border-purple-500','orange'=>'border-orange-500','red'=>'border-red-500'];
    @endphp
    @foreach($cartes as $carte)
    <div class="bg-white rounded-xl shadow p-4 border-l-4 {{ $borders[$carte['color']] }}">
        <p class="text-xs text-gray-500 mb-1">{{ $carte['label'] }}</p>
        <p class="text-3xl font-bold text-gray-800">{{ $carte['val'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Alertes stock --}}
    @if($alertesStock->count() > 0)
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-red-600 mb-4">⚠️ Alertes stock bas</h2>
        <div class="space-y-3">
            @foreach($alertesStock as $produit)
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-700">{{ $produit->nom }}</span>
                <div class="flex items-center gap-2">
                    <span class="text-red-600 font-medium">
                        {{ $produit->quantite_stock }} {{ $produit->unite }}
                    </span>
                    <a href="{{ route('admin.mouvements.create') }}"
                       class="bg-red-50 text-red-600 text-xs px-2 py-0.5 rounded hover:bg-red-100">
                        Réapprovisionner
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Prochaines visites --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">🗓️ Prochaines visites</h2>
            <a href="{{ route('admin.visites.index') }}" class="text-green-700 text-xs hover:underline">
                Voir tout →
            </a>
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

    {{-- Dernières ventes --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">💰 Dernières ventes</h2>
            <a href="{{ route('admin.ventes.index') }}" class="text-green-700 text-xs hover:underline">
                Voir tout →
            </a>
        </div>
        @forelse($ventesRecentes as $vente)
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <span class="text-gray-700">
                {{ $vente->animal?->nom ?? $vente->produit?->nom ?? '—' }}
            </span>
            <span class="text-green-700 font-medium">
                {{ number_format($vente->prix * $vente->quantite, 0, ',', ' ') }} FCFA
            </span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune vente récente.</p>
        @endforelse
    </div>

    {{-- Missions planifiées --}}
    <div class="bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">🚗 Missions planifiées</h2>
            <a href="{{ route('admin.missions.index') }}" class="text-green-700 text-xs hover:underline">
                Voir tout →
            </a>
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

</div>

@endsection