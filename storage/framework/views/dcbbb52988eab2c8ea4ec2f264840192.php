
<?php $__env->startSection('title', 'Nos animaux — Ferme Parc BDD'); ?>

<?php $__env->startSection('content'); ?>

<div class="bg-green-900 text-white py-12 px-8 text-center">
    <h1 class="text-4xl font-bold">Nos animaux</h1>
    <p class="text-green-200 mt-2">Tous nos animaux disponibles à l'achat</p>
</div>

<div class="max-w-6xl mx-auto px-8 py-12">

    
    <form method="GET" class="flex gap-3 mb-10 flex-wrap items-center">
        <select name="categorie"
                class="border rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-green-500 bg-white shadow-sm">
            <option value="">Toutes catégories</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->id); ?>" <?php echo e(request('categorie') == $cat->id ? 'selected' : ''); ?>>
                    <?php echo e($cat->nom); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button type="submit"
                class="bg-green-800 text-white px-6 py-2 rounded-xl text-sm hover:bg-green-900 transition">
            Filtrer
        </button>
        <?php if(request('categorie')): ?>
        <a href="<?php echo e(route('vitrine.animaux')); ?>"
           class="text-gray-500 text-sm hover:underline">Réinitialiser</a>
        <?php endif; ?>
        <span class="text-gray-400 text-sm ml-auto"><?php echo e($animaux->total()); ?> animal(s) trouvé(s)</span>
    </form>

    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $animaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $animal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a href="<?php echo e(route('vitrine.animal', $animal)); ?>"
           class="group bg-white rounded-2xl shadow hover:shadow-xl transition-all overflow-hidden">
            <?php if($animal->medias->first()): ?>
                <div class="overflow-hidden h-48">
                    <img src="<?php echo e($animal->medias->first()->getUrl()); ?>"
                         alt="<?php echo e($animal->espece->nom); ?>"
                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
            <?php else: ?>
                <div class="w-full h-48 bg-green-50 flex items-center justify-center text-5xl">🐾</div>
            <?php endif; ?>
            <div class="p-4">
                <h3 class="font-bold text-gray-800"><?php echo e($animal->nom ?? $animal->espece->nom); ?></h3>
                <p class="text-sm text-gray-500"><?php echo e($animal->espece->nom); ?></p>
                <?php if($animal->race): ?>
                    <p class="text-xs text-gray-400"><?php echo e($animal->race->nom); ?></p>
                <?php endif; ?>
                <div class="flex items-center justify-between mt-3">
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">
                        Disponible
                    </span>
                    <span class="text-green-700 text-xs font-medium">Voir →</span>
                </div>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-4 text-center py-20">
            <p class="text-5xl mb-4">🐾</p>
            <p class="text-gray-400">Aucun animal disponible dans cette catégorie.</p>
            <a href="<?php echo e(route('vitrine.animaux')); ?>" class="text-green-700 text-sm hover:underline mt-2 block">
                Voir toutes les catégories
            </a>
        </div>
        <?php endif; ?>
    </div>

    <div class="mt-10"><?php echo e($animaux->withQueryString()->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/animaux.blade.php ENDPATH**/ ?>