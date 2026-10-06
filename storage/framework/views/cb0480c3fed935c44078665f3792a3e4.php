<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion à l'espace admin de la Ferme Parc BDD</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-green-950 min-h-screen flex items-center justify-center">

    <div class="bg-white rounded-2xl shadow-2xl p-10 w-full max-w-md">

        <div class="text-center mb-8">
            <div class="text-5xl mb-3"><img src="<?php echo e(asset('images/bdd.jpg')); ?>" alt="Ferme Parc BDD" class="h-10 w-auto mx-auto"></div>
            <h1 class="text-2xl font-bold text-gray-800">Ferme Parc BDD</h1>
            <p class="text-gray-500 text-sm mt-1">Espace de gestion — Accès réservé</p>
        </div>

        
        <?php if($errors->any()): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
            <?php echo e($errors->first()); ?>

        </div>
        <?php endif; ?>

        
        <?php if(session('status')): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
            <?php echo e(session('status')); ?>

        </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.login')); ?>" class="space-y-5">
            <?php echo csrf_field(); ?>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Adresse email
                </label>
                <input type="email" id="email" name="email"
                       value="<?php echo e(old('email')); ?>" required autofocus
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                    Mot de passe
                </label>
                <input type="password" id="password" name="password" required
                       class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                              focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember"
                       class="rounded border-gray-300 text-green-600">
                <label for="remember" class="text-sm text-gray-600">Se souvenir de moi</label>
            </div>

            <button type="submit"
                    class="w-full bg-green-800 text-white py-3 rounded-xl font-semibold
                           hover:bg-green-900 transition text-sm">
                Se connecter
            </button>
        </form>

        <p class="text-center text-xs text-gray-400 mt-6">
            <a href="<?php echo e(route('accueil')); ?>" class="hover:text-gray-600">← Retour à la vitrine</a>
        </p>

    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/auth/login.blade.php ENDPATH**/ ?>