<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Back-office'); ?> — Ferme Parc BDD</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover { transform: translateX(4px); }
        .card-hover { transition: all 0.2s ease; }
        .card-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex">

    <aside class="w-64 bg-gradient-to-b from-green-900 to-green-950 text-white flex flex-col h-screen fixed top-0 left-0 z-10 shadow-2xl">

        <div class="p-6 border-b border-green-800/50">
            <?php if(file_exists(public_path('images/logo.png'))): ?>
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Ferme Parc BDD" class="h-12 w-auto mb-3">
            <?php else: ?>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center text-sm font-bold">F</div>
                    <span class="font-bold text-lg">Ferme Parc BDD</span>
                </div>
            <?php endif; ?>
            <div class="flex items-center gap-3">
                <?php if(auth()->user()->photo): ?>
                    <img src="<?php echo e(asset('storage/' . auth()->user()->photo)); ?>"
                         class="w-9 h-9 rounded-full object-cover border-2 border-green-500">
                <?php else: ?>
                    <div class="w-9 h-9 rounded-full bg-green-700 flex items-center justify-center text-sm font-bold">
                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                    </div>
                <?php endif; ?>
                <div>
                    <p class="text-sm font-medium text-white"><?php echo e(auth()->user()->name); ?></p>
                    <span class="text-xs bg-green-600/50 px-2 py-0.5 rounded-full text-green-200">
                        <?php echo e(auth()->user()->getRoleNames()->first()); ?>

                    </span>
                </div>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

            <p class="text-xs text-green-500 uppercase tracking-widest px-3 mb-2 mt-2">Principal</p>

            <a href="<?php echo e(route('admin.dashboard')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg> Dashboard
            </a>

            <a href="<?php echo e(route('admin.animaux.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.animaux*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">🐄</span> Animaux
            </a>

            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|veterinaire')): ?>
            <a href="<?php echo e(route('admin.soins.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.soins*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">🩺</span> Soins
            </a>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
            <p class="text-xs text-green-500 uppercase tracking-widest px-3 mb-2 mt-4">Commerce</p>

            <a href="<?php echo e(route('admin.produits.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.produits*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">📦</span> Produits & Stock
            </a>

            <a href="<?php echo e(route('admin.mouvements.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.mouvements*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg> Mouvements stock
            </a>

            <a href="<?php echo e(route('admin.ventes.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.ventes*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Ventes
            </a>

            <p class="text-xs text-green-500 uppercase tracking-widest px-3 mb-2 mt-4">Clients</p>

            <a href="<?php echo e(route('admin.visites.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.visites*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">🗓️</span> Visites
            </a>
            <a href="<?php echo e(route('admin.agenda')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                <?php echo e(request()->routeIs('admin.agenda') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">📅</span> Agenda
            </a>

            <a href="<?php echo e(route('admin.demandes.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.demandes*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Demandes</span>
                <?php $nb = \App\Models\Demande::where('statut','recue')->count(); ?>
                <?php if($nb > 0): ?>
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                    <?php echo e($nb); ?>

                </span>
                <?php endif; ?>
            </a>

            <a href="<?php echo e(route('admin.contact.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.contact*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>Messages de contact</span>
                <?php $nbContact = \App\Models\ContactMessage::where('statut','non_lu')->count(); ?>
                <?php if($nbContact > 0): ?>
                <span class="ml-auto bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                    <?php echo e($nbContact); ?>

                </span>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
            <p class="text-xs text-green-500 uppercase tracking-widest px-3 mb-2 mt-4">Administration</p>

            <a href="<?php echo e(route('admin.missions.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.missions*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">🚗</span> Ordres de mission
            </a>

            <a href="<?php echo e(route('admin.categories.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.categories*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">🗂️</span> Catégories
            </a>

            <a href="<?php echo e(route('admin.especes.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.especes*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">🔬</span> Espèces & Races
            </a>

            <a href="<?php echo e(route('admin.employes.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.employes*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">👥</span> Employés
            </a>

            <a href="<?php echo e(route('admin.galerie.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                <?php echo e(request()->routeIs('admin.galerie*') ? 'bg-green-600 text-white' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg> Galerie
            </a>
            <a href="<?php echo e(route('admin.apropos.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                <?php echo e(request()->routeIs('admin.apropos*') ? 'bg-green-600 text-white' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                 <span>ℹ️</span> À propos
            </a>
            <a href="<?php echo e(route('admin.logs.index')); ?>"
                class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                <?php echo e(request()->routeIs('admin.logs*') ? 'bg-green-600 text-white' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Historique
            </a>

            <a href="<?php echo e(route('admin.users.index')); ?>"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
               <?php echo e(request()->routeIs('admin.users*') ? 'bg-green-600 text-white shadow-lg' : 'text-green-200 hover:bg-green-800/50 hover:text-white'); ?>">
                <span class="text-base">⚙️</span> Utilisateurs
            </a>
            <?php endif; ?>

        </nav>

        <div class="p-4 border-t border-green-800/50 space-y-1">
            <a href="<?php echo e(route('accueil')); ?>" target="_blank"
               class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm
                      text-green-200 hover:bg-green-800/50 hover:text-white transition">
                <span>🌐</span> Voir la vitrine
            </a>
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit"
                        class="sidebar-link w-full text-left flex items-center gap-3 px-3 py-2.5
                               rounded-xl text-sm text-red-300 hover:bg-red-900/30 hover:text-red-200 transition">
                    <span>🚪</span> Se déconnecter
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-64 min-h-screen">

        
        <div class="bg-white border-b border-gray-200 px-8 py-4 flex justify-between items-center sticky top-0 z-10 shadow-sm">
            <div>
                <h2 class="text-sm font-medium text-gray-500">
                    <?php echo $__env->yieldContent('breadcrumb', 'Tableau de bord'); ?>
                </h2>
            </div>
            <div class="flex items-center gap-4">
                <a href="<?php echo e(route('admin.notifications')); ?>" class="relative text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <?php $notifCount = auth()->user()->unreadNotifications->count(); ?>
                    <?php if($notifCount > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs
                                  rounded-full w-4 h-4 flex items-center justify-center">
                        <?php echo e($notifCount); ?>

                    </span>
                    <?php endif; ?>
                </a>
                <div class="flex items-center gap-2">
                    <?php if(auth()->user()->photo): ?>
                        <img src="<?php echo e(asset('storage/' . auth()->user()->photo)); ?>"
                             class="w-8 h-8 rounded-full object-cover">
                    <?php else: ?>
                        <div class="w-8 h-8 rounded-full bg-green-600 flex items-center justify-center text-white text-xs font-bold">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                        </div>
                    <?php endif; ?>
                    <span class="text-sm text-gray-700 font-medium"><?php echo e(auth()->user()->name); ?></span>
                </div>
            </div>
        </div>

        <div class="p-8">
            <?php if(session('success')): ?>
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <?php echo e(session('success')); ?>

            </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <?php echo e(session('error')); ?>

            </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

</body>
</html><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/layouts/admin.blade.php ENDPATH**/ ?>