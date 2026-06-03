@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-800">Tableau de bord</h1>
    <p class="text-gray-500 text-sm mt-1">{{ now()->isoFormat('dddd D MMMM YYYY') }}</p>
</div>

{{-- Cartes stats — tout le monde --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-green-500">
        <p class="text-xs text-gray-400 uppercase tracking-wide">Total animaux</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_animaux'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-blue-500">
        <p class="text-xs text-gray-400 uppercase tracking-wide">Disponibles</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['animaux_disponibles'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-yellow-500">
        <p class="text-xs text-gray-400 uppercase tracking-wide">En soin</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['animaux_en_soin'] }}</p>
    </div>

    @role('admin|superviseur')
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-purple-500">
        <p class="text-xs text-gray-400 uppercase tracking-wide">Ventes du mois</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['ventes_du_mois'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-orange-500">
        <p class="text-xs text-gray-400 uppercase tracking-wide">Visites à venir</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['visites_a_venir'] }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 border-l-4 border-red-500">
        <p class="text-xs text-gray-400 uppercase tracking-wide">Demandes en attente</p>
        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['demandes_en_attente'] }}</p>
    </div>
    @endrole
</div>

{{-- GRAPHIQUES — Admin et Superviseur --}}
@role('admin|superviseur')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Graphique Ventes 6 mois --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">
            Ventes — 6 derniers mois
        </h2>
        <canvas id="chartVentes" height="200"></canvas>
    </div>

    {{-- Graphique Animaux par catégorie --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">
            Animaux par catégorie
        </h2>
        <canvas id="chartCategories" height="200"></canvas>
    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    {{-- Graphique Soins par type --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">
            Soins par type d’intervention
        </h2>
        <canvas id="chartSoins" height="200"></canvas>
    </div>

    {{-- Alertes stock --}}
    @if($alertesStock->count() > 0)
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-base font-semibold text-red-600 mb-4">Alertes stock bas</h2>
        <div class="space-y-3">
            @foreach($alertesStock as $produit)
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-700">{{ $produit->nom }}</span>
                <div class="flex items-center gap-2">
                    <div class="w-24 bg-gray-100 rounded-full h-2">
                        @php
                            $pct = $produit->seuil_alerte > 0
                                ? min(100, ($produit->quantite_stock / $produit->seuil_alerte) * 100)
                                : 0;
                        @endphp
                        <div class="bg-red-500 h-2 rounded-full"
                             style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="text-xs text-red-600 font-medium">
                        {{ $produit->quantite_stock }} {{ $produit->unite }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Prochaines visites --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">Prochaines visites</h2>
            <a href="{{ route('admin.visites.index') }}"
               class="text-green-700 text-xs hover:underline">Voir tout →</a>
        </div>
        @forelse($prochainesVisites as $visite)
        <div class="flex justify-between items-center py-2.5 border-b last:border-0 text-sm">
            <div>
                <p class="font-medium text-gray-800">{{ $visite->nom_groupe }}</p>
                <p class="text-xs text-gray-400">{{ $visite->nombre_personnes }} personnes</p>
            </div>
            <span class="text-xs text-gray-500 bg-gray-50 px-2 py-1 rounded-lg">
                {{ $visite->date->format('d/m/Y') }}
            </span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune visite confirmée à venir.</p>
        @endforelse
    </div>

    {{-- Dernières ventes --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-base font-semibold text-gray-800">💰 Dernières ventes</h2>
            <a href="{{ route('admin.ventes.index') }}"
               class="text-green-700 text-xs hover:underline">Voir tout →</a>
        </div>
        @forelse($ventesRecentes as $vente)
        <div class="flex justify-between items-center py-2.5 border-b last:border-0 text-sm">
            <span class="text-gray-700">
                {{ $vente->animal?->nom ?? $vente->produit?->nom ?? '—' }}
            </span>
            <span class="text-green-700 font-semibold">
                {{ number_format($vente->prix * $vente->quantite, 0, ',', ' ') }} FCFA
            </span>
        </div>
        @empty
        <p class="text-gray-400 text-sm">Aucune vente récente.</p>
        @endforelse
    </div>

</div>

{{-- Scripts Chart.js --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const couleurs = [
    '#16a34a', '#15803d', '#166534', '#4ade80',
    '#86efac', '#bbf7d0', '#3b82f6', '#f59e0b',
    '#ef4444', '#8b5cf6'
];

// Graphique Ventes 6 mois
new Chart(document.getElementById('chartVentes'), {
    type: 'bar',
    data: {
        labels: @json($ventesParMois->pluck('mois')),
        datasets: [{
            label: 'Ventes (FCFA)',
            data: @json($ventesParMois->pluck('total')),
            backgroundColor: '#16a34a',
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f3f4f6' },
                ticks: {
                    callback: val => val.toLocaleString('fr') + ' F'
                }
            },
            x: { grid: { display: false } }
        }
    }
});

// Graphique Animaux par catégorie
new Chart(document.getElementById('chartCategories'), {
    type: 'doughnut',
    data: {
        labels: @json($animauxParCategorie->pluck('nom')),
        datasets: [{
            data: @json($animauxParCategorie->pluck('animaux_count')),
            backgroundColor: couleurs,
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 15, font: { size: 11 } }
            }
        },
        cutout: '65%'
    }
});

// Graphique Soins par type
new Chart(document.getElementById('chartSoins'), {
    type: 'bar',
    data: {
        labels: @json($soinsParType->pluck('type_intervention')->map(fn($t) => ucfirst(str_replace('_', ' ', $t)))),
        datasets: [{
            label: 'Nombre de soins',
            data: @json($soinsParType->pluck('total')),
            backgroundColor: '#3b82f6',
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: {
                beginAtZero: true,
                grid: { color: '#f3f4f6' },
                ticks: { stepSize: 1 }
            },
            y: { grid: { display: false } }
        }
    }
});
</script>
@endrole

{{-- Vétérinaire uniquement --}}
@role('veterinaire')
<div class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    <h2 class="text-base font-semibold text-gray-800 mb-4">🩺 Derniers soins enregistrés</h2>
    @forelse(\App\Models\Soin::with('animal.espece')->latest()->take(8)->get() as $soin)
    <div class="flex justify-between items-center text-sm py-2.5 border-b last:border-0">
        <div>
            <p class="font-medium">
                {{ $soin->animal->nom ?? $soin->animal->espece->nom ?? '—' }}
            </p>
            <p class="text-xs text-gray-400">
                {{ ucfirst(str_replace('_', ' ', $soin->type_intervention)) }}
            </p>
        </div>
        <span class="text-xs text-gray-400">{{ $soin->date->format('d/m/Y') }}</span>
    </div>
    @empty
    <p class="text-gray-400 text-sm">Aucun soin récent.</p>
    @endforelse
    <div class="mt-4">
        <a href="{{ route('admin.soins.create') }}"
           class="bg-green-700 text-white px-4 py-2 rounded-xl text-sm hover:bg-green-800 transition">
            + Enregistrer un soin
        </a>
    </div>
</div>
@endrole

@endsection