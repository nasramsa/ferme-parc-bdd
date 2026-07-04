@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="mb-8 flex justify-between items-start flex-wrap gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
        <p class="text-gray-500 text-sm mt-1">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
    </div>
    <div x-data="{ refreshing: false }" class="flex gap-2">
        <button @click="refreshing = true; setTimeout(() => location.reload(), 500)"
                :class="refreshing && 'opacity-50 cursor-not-allowed'"
                class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-800 transition">
            Rafraichir
        </button>
    </div>
</div>

{{-- Onglets des statistiques --}}
<div x-data="{ tabActif: 'general' }" class="mb-8">
    <div class="flex gap-2 mb-4 border-b border-gray-200 overflow-x-auto">
        <button @click="tabActif = 'general'"
                :class="tabActif === 'general' ? 'border-green-500 text-green-700' : 'border-transparent text-gray-600 hover:text-gray-800'"
                class="pb-2 border-b-2 transition text-sm font-medium whitespace-nowrap">
            Général
        </button>
        @role('admin|superviseur')
        <button @click="tabActif = 'ventes'"
                :class="tabActif === 'ventes' ? 'border-green-500 text-green-700' : 'border-transparent text-gray-600 hover:text-gray-800'"
                class="pb-2 border-b-2 transition text-sm font-medium whitespace-nowrap">
            Ventes & Revenus
        </button>
        <button @click="tabActif = 'operations'"
                :class="tabActif === 'operations' ? 'border-green-500 text-green-700' : 'border-transparent text-gray-600 hover:text-gray-800'"
                class="pb-2 border-b-2 transition text-sm font-medium whitespace-nowrap">
            Opérations
        </button>
        @endrole
    </div>

    {{-- Tab: Général --}}
    <div x-show="tabActif === 'general'" x-transition class="space-y-6">
        {{-- Stats animaux — tout le monde --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-500 hover:shadow-md transition cursor-pointer"
                 x-data @click="$refs.totalAnimaux.scrollIntoView({behavior: 'smooth'})">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Total animaux</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['total_animaux'] }}</p>
                <p class="text-xs text-green-600 mt-1">{{ $stats['animaux_disponibles'] }} disponibles</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Disponibles</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['animaux_disponibles'] }}</p>
                <div class="w-full bg-gray-200 rounded-full h-1 mt-2">
                    <div class="bg-blue-500 h-1 rounded-full" 
                         style="width: {{ $stats['total_animaux'] > 0 ? ($stats['animaux_disponibles'] / $stats['total_animaux'] * 100) : 0 }}%"></div>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-yellow-500 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">En soin</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['animaux_en_soin'] }}</p>
            </div>
        </div>
    </div>

    {{-- Tab: Ventes & Revenus --}}
    @role('admin|superviseur')
    <div x-show="tabActif === 'ventes'" x-transition class="space-y-6">
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-purple-500 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Ventes du mois</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['ventes_du_mois'] }}</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-green-600 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Revenu du mois</p>
                <p class="text-2xl font-bold text-green-700">~{{ number_format($stats['ventes_du_mois'] * 50000, 0, ',', ' ') }} FCFA</p>
                <p class="text-xs text-gray-500 mt-1">*estimation</p>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-orange-500 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Visites à venir</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['visites_a_venir'] }}</p>
            </div>
        </div>
    </div>

    {{-- Tab: Opérations --}}
    <div x-show="tabActif === 'operations'" x-transition class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-red-500 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Demandes en attente</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['demandes_en_attente'] }}</p>
                <a href="{{ route('admin.demandes.index') }}" class="text-xs text-red-600 hover:underline mt-2 inline-block">
                    Voir les demandes →
                </a>
            </div>
            <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-600 hover:shadow-md transition">
                <p class="text-xs text-gray-500 mb-1 font-semibold uppercase">Animaux en soin</p>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['animaux_en_soin'] }}</p>
                <p class="text-xs text-blue-600 mt-2">
                    @if($stats['animaux_en_soin'] > 0)
                        Attention requise
                    @else
                        Tous en bonne santé
                    @endif
                </p>
            </div>
        </div>
    </div>
    @endrole

</div>

@hasanyrole('admin|superviseur')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    @if($alertesStock->count() > 0)
    <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
        <h2 class="text-base font-semibold text-red-600 mb-4">Alertes stock bas</h2>
        <div class="space-y-3 max-h-48 overflow-y-auto">
            @foreach($alertesStock as $produit)
            <div class="flex justify-between items-center text-sm p-2 hover:bg-red-50 rounded transition">
                <span class="text-gray-700 font-medium">{{ $produit->nom }}</span>
                <span class="text-red-600 font-bold">
                    {{ $produit->quantite_stock }} {{ $produit->unite }}
                </span>
            </div>
            @endforeach
        </div>
        <a href="{{ route('admin.produits.index') }}" class="text-xs text-red-600 hover:underline mt-3 inline-block">
            Gérer les stocks →
        </a>
    </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                <span>🗓️</span> Prochaines visites
            </h2>
            <a href="{{ route('admin.visites.index') }}" class="text-green-700 text-xs hover:underline font-medium">Voir tout →</a>
        </div>
        <div class="space-y-3 max-h-48 overflow-y-auto">
            @forelse($prochainesVisites as $visite)
            <div class="flex justify-between items-center text-sm p-2 hover:bg-green-50 rounded transition border-l-2 border-green-500">
                <div>
                    <p class="font-medium text-gray-800">{{ $visite->nom_groupe }}</p>
                    <p class="text-xs text-gray-500">{{ $visite->nombre_personnes }} personnes</p>
                </div>
                <span class="text-gray-600 text-xs font-semibold">{{ $visite->date->format('d/m') }}</span>
            </div>
            @empty
            <p class="text-gray-400 text-sm text-center py-4">Aucune visite confirmée</p>
            @endforelse
        </div>
    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                Dernières ventes
            </h2>
            <a href="{{ route('admin.ventes.index') }}" class="text-green-700 text-xs hover:underline font-medium">Voir tout →</a>
        </div>
        <div class="space-y-3 max-h-48 overflow-y-auto">
            @forelse($ventesRecentes as $vente)
            <div class="flex justify-between items-center text-sm p-2 hover:bg-green-50 rounded transition">
                <span class="text-gray-700 font-medium">{{ $vente->animal?->nom ?? $vente->produit?->nom ?? '—' }}</span>
                <span class="text-green-700 font-bold">
                    {{ number_format($vente->prix * $vente->quantite, 0, ',', ' ') }} FCFA
                </span>
            </div>
            @empty
            <p class="text-gray-400 text-sm text-center py-4">Aucune vente récente</p>
            @endforelse
        </div>
    </div>

    @role('admin')
    <div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Missions planifiées
            </h2>
            <a href="{{ route('admin.missions.index') }}" class="text-green-700 text-xs hover:underline font-medium">Voir tout →</a>
        </div>
        <div class="space-y-3 max-h-48 overflow-y-auto">
            @forelse($prochainsMissions as $mission)
            <div class="flex justify-between items-center text-sm p-2 hover:bg-blue-50 rounded transition border-l-2 border-blue-500">
                <div>
                    <p class="font-medium text-gray-800">{{ $mission->destination }}</p>
                    <p class="text-xs text-gray-500">{{ $mission->responsable->name }}</p>
                </div>
                <span class="text-gray-600 text-xs font-semibold">{{ $mission->date_prevue->format('d/m') }}</span>
            </div>
            @empty
            <p class="text-gray-400 text-sm text-center py-4">Aucune mission planifiée</p>
            @endforelse
        </div>
    </div>
    @endrole

</div>
@endhasanyrole

@hasanyrole('admin|veterinaire')
<div class="bg-white rounded-xl shadow p-6 max-w-2xl hover:shadow-lg transition mt-6">
    <h2 class="text-base font-semibold text-gray-800 mb-4 flex items-center gap-2">
        <span>Derniers soins enregistrés</span>
    </h2>
    <div class="space-y-3 max-h-48 overflow-y-auto">
        @forelse(\App\Models\Soin::with('animal.espece')->latest()->take(8)->get() as $soin)
        <div class="flex justify-between items-center text-sm p-2 hover:bg-yellow-50 rounded transition">
            <div>
                <p class="font-medium text-gray-800">{{ $soin->animal->nom ?? $soin->animal->espece->nom ?? '—' }}</p>
                <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_',' ',$soin->type_intervention)) }}</p>
            </div>
            <span class="text-gray-400 text-xs font-semibold">{{ $soin->date->format('d/m/Y') }}</span>
        </div>
        @empty
        <p class="text-gray-400 text-sm text-center py-4">Aucun soin récent</p>
        @endforelse
    </div>
    <div class="mt-4 flex gap-2">
        <a href="{{ route('admin.soins.create') }}"
           class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800 transition">
            + Enregistrer un soin
        </a>
    </div>
</div>
@endhasanyrole

@endsection