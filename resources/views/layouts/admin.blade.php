<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Back-office') — Ferme Parc BDD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex">

    <aside class="w-64 bg-green-900 text-white flex flex-col h-screen fixed top-0 left-0 z-10">

        {{-- Logo + infos utilisateur --}}
        <div class="p-6 border-b border-green-800">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}"
                     alt="Ferme Parc BDD" class="h-10 w-auto mb-3">
            @else
                <h1 class="text-lg font-bold mb-1">🐾 Ferme Parc BDD</h1>
            @endif
            <p class="text-xs text-green-300">{{ auth()->user()->name }}</p>
            <span class="text-xs bg-green-700 px-2 py-0.5 rounded mt-1 inline-block">
                {{ auth()->user()->getRoleNames()->first() }}
            </span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.dashboard') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.animaux.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.animaux*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                🐄 Animaux
            </a>

            @role('admin|veterinaire')
            <a href="{{ route('admin.soins.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.soins*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                🩺 Soins
            </a>
            @endrole

            @role('admin|superviseur')
            <a href="{{ route('admin.produits.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.produits*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                📦 Produits & Stock
            </a>

            <a href="{{ route('admin.mouvements.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.mouvements*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                📊 Mouvements stock
            </a>

            <a href="{{ route('admin.ventes.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.ventes*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                💰 Ventes
            </a>

            <a href="{{ route('admin.visites.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.visites*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                🗓️ Visites
            </a>

            <a href="{{ route('admin.demandes.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.demandes*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                📋 Demandes
                @php $nb = \App\Models\Demande::where('statut','recue')->count(); @endphp
                @if($nb > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2">
                    {{ $nb }}
                </span>
                @endif
            </a>
            @endrole

            @role('admin')
            <a href="{{ route('admin.missions.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.missions*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                🚗 Ordres de mission
            </a>

            <a href="{{ route('admin.especes.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.especes*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                🔬 Espèces & Races
            </a>

            <a href="{{ route('admin.categories.index') }}"
                class="flex items-center gap-3 p-3 rounded-lg transition text-sm
                {{ request()->routeIs('admin.categories*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                 🗂️ Catégories
            </a>

            <a href="{{ route('admin.employes.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.employes*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                👥 Employés
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 p-3 rounded-lg transition text-sm
               {{ request()->routeIs('admin.users*') ? 'bg-green-700 font-medium' : 'hover:bg-green-800' }}">
                ⚙️ Utilisateurs
            </a>
            @endrole

        </nav>

        {{-- Bas de sidebar --}}
        <div class="p-4 border-t border-green-800 space-y-1">
            <a href="{{ route('accueil') }}" target="_blank"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-green-800 text-sm transition">
                🌐 Voir la vitrine
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left flex items-center gap-3 p-3 rounded-lg
                               hover:bg-red-800 transition text-sm text-red-300">
                    🚪 Se déconnecter
                </button>
            </form>
        </div>

    </aside>

    {{-- Contenu principal --}}
    <main class="flex-1 ml-64 p-8">

        {{-- Topbar --}}
        <div class="flex justify-end mb-6">
            @php $notifCount = auth()->user()->unreadNotifications->count(); @endphp
            <a href="{{ route('admin.notifications') }}" class="relative text-2xl">
                🔔
                @if($notifCount > 0)
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs
                              rounded-full w-5 h-5 flex items-center justify-center">
                    {{ $notifCount }}
                </span>
                @endif
            </a>
        </div>

        {{-- Messages flash --}}
        @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6 text-sm">
            ✅ {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-6 text-sm">
            ❌ {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

</body>
</html>