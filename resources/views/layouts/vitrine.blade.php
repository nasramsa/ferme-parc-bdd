<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.5/cdn.min.js"></script>
    <title>@yield('title', 'Ferme Parc BDD')</title>
    <meta name="description" content="@yield('description', 'Ferme Parc BDD - Bayakh, Sénégal')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 flex flex-col min-h-screen">

    {{-- ===== NAVBAR ===== --}}
    <nav class="bg-green-900 text-white px-8 py-4 flex justify-between items-center sticky top-0 z-10 shadow">
        <a href="{{ route('accueil') }}" class="text-xl font-bold flex items-center gap-2">
            <img src="{{ asset('images/logo.jpg') }}" alt="Ferme Parc BDD" class="h-10 w-auto">Ferme Parc BDD
        </a>
        <div class="flex gap-6 text-sm items-center">
            <a href="{{ route('accueil') }}"
               class="{{ request()->routeIs('accueil') ? 'text-green-300 font-medium' : 'hover:text-green-300' }}">
                Accueil
            </a>
            <a href="{{ route('vitrine.apropos') }}"
               class="{{ request()->routeIs('vitrine.apropos') ? 'text-green-300 font-medium' : 'hover:text-green-300' }}">
                À propos
            </a>
            <a href="{{ route('vitrine.galerie') }}"
               class="{{ request()->routeIs('vitrine.galerie') ? 'text-green-300 font-medium' : 'hover:text-green-300' }}">
                Galerie
            </a>
            <a href="{{ route('vitrine.animaux') }}"
               class="{{ request()->routeIs('vitrine.animaux*') ? 'text-green-300 font-medium' : 'hover:text-green-300' }}">
                Nos animaux
            </a>
            <a href="{{ route('vitrine.faq') }}"
               class="{{ request()->routeIs('vitrine.faq') ? 'text-green-300 font-medium' : 'hover:text-green-300' }}">
                FAQ
            </a>
            <a href="{{ route('vitrine.contact') }}"
               class="{{ request()->routeIs('vitrine.contact') ? 'text-green-300 font-medium' : 'hover:text-green-300' }}">
                Contact
            </a>
        </div>
    </nav>

    {{-- ===== CONTENU ===== --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-green-900 text-green-200 py-10 px-8 mt-auto">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="font-bold text-white mb-2"><img src="{{ asset('images/logo.jpg') }}" alt="Ferme Parc BDD" class="h-10 w-auto">Ferme Parc BDD</h3>
                <p class="text-sm">Bayakh, Sénégal</p>
                <p class="text-sm">+221 78 012 27 18</p>
                <p class="text-sm">+221 77 913 67 95</p>
            </div>
            <div>
                <h3 class="font-bold text-white mb-2">Navigation</h3>
                <ul class="space-y-1 text-sm">
                    <li><a href="{{ route('accueil') }}" class="hover:text-white">Accueil</a></li>
                    <li><a href="{{ route('vitrine.animaux') }}" class="hover:text-white">Nos animaux</a></li>
                    <li><a href="{{ route('vitrine.contact') }}" class="hover:text-white">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-white mb-2">Horaires</h3>
                <p class="text-sm">Mardi – Vendredi : 9h – 18h</p>
                <p class="text-sm">Samedi - Dimanche : 9h – 18h</p>
            </div>
        </div>
        <div class="text-center text-xs mt-8 border-t border-green-800 pt-4">
            © {{ date('Y') }} Ferme Parc BDD — Tous droits réservés
        </div>
    </footer>

</body>
</html>