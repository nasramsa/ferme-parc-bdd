<?php $__env->startSection('title', 'Espèce : ' . $espece->nom); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="<?php echo e(route('admin.especes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour aux espèces</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2"><?php echo e($espece->nom); ?></h1>
        <p class="text-gray-500 text-sm"><?php echo e($espece->categorie->nom); ?></p>
    </div>
    <a href="<?php echo e(route('admin.especes.edit', $espece)); ?>"
       class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        Modifier l'espèce
    </a>
</div>

<?php if(session('success')): ?>
<div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 text-sm">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>
<?php if(session('error')): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
    <?php echo e(session('error')); ?>

</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Informations</h2>
        <dl class="space-y-3 text-sm">
            <div><dt class="text-gray-500">Catégorie</dt><dd class="font-medium"><?php echo e($espece->categorie->nom); ?></dd></div>
            <div><dt class="text-gray-500">Description</dt><dd class="font-medium"><?php echo e($espece->description ?? '—'); ?></dd></div>
            <div><dt class="text-gray-500">Nombre de races</dt><dd class="font-medium"><?php echo e($espece->races->count()); ?></dd></div>
            <div><dt class="text-gray-500">Animaux enregistrés</dt><dd class="font-medium"><?php echo e($espece->animaux->count()); ?></dd></div>
        </dl>
    </div>

    
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Races de l'espèce</h2>

        
        <?php $__empty_1 = true; $__currentLoopData = $espece->races; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $race): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex justify-between items-center text-sm py-2.5 border-b last:border-0">
            <div>
                <p class="font-medium"><?php echo e($race->nom); ?></p>
                <p class="text-xs text-gray-400">
                    <?php echo e($race->type_production ?? '—'); ?>

                    <?php if($race->origine): ?> · <?php echo e($race->origine); ?> <?php endif; ?>
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-gray-400 text-xs"><?php echo e($race->animaux->count()); ?> animal(aux)</span>
                <?php if($race->animaux->count() == 0): ?>
                <form method="POST"
                      action="<?php echo e(route('admin.especes.races.destroy', [$espece, $race])); ?>"
                      onsubmit="return confirm('Supprimer la race <?php echo e($race->nom); ?> ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="text-red-500 hover:text-red-700 text-xs hover:underline">Supprimer</button>
                </form>
                <?php else: ?>
                <span class="text-gray-300 text-xs cursor-not-allowed" title="Impossible : des animaux utilisent cette race">Supprimer</span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-400 text-sm mb-4">Aucune race enregistrée pour le moment.</p>
        <?php endif; ?>

        
        <div class="mt-6 pt-5 border-t border-gray-100">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">+ Ajouter une race</h3>
            <form method="POST" action="<?php echo e(route('admin.especes.races.store', $espece)); ?>" class="space-y-3">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Nom de la race *</label>
                    <input type="text" name="nom" value="<?php echo e(old('nom')); ?>" required
                           placeholder="Ex : Brahmane, Black Angus, Merinos..."
                           class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Type de production</label>
                        <input type="text" name="type_production" value="<?php echo e(old('type_production')); ?>"
                               placeholder="Ex : Viande, Lait, Mixte..."
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Origine</label>
                        <input type="text" name="origine" value="<?php echo e(old('origine')); ?>"
                               placeholder="Ex : Inde, USA, Sénégal..."
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Caractéristiques</label>
                    <textarea name="caracteristiques" rows="2"
                              placeholder="Résistance à la chaleur, gabarit imposant..."
                              class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('caracteristiques')); ?></textarea>
                </div>
                <button type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-medium text-sm py-2 rounded-lg transition">
                    Enregistrer la race
                </button>
            </form>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\especes\show.blade.php ENDPATH**/ ?>