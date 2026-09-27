
<?php $__env->startSection('title', 'Détail produit'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.produits.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2"><?php echo e($produit->nom); ?></h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Type</dt><dd class="font-medium"><?php echo e($produit->type ?? '—'); ?></dd></div>
            <div><dt class="text-gray-500">Unité</dt><dd class="font-medium"><?php echo e($produit->unite ?? '—'); ?></dd></div>
            <div><dt class="text-gray-500">Stock actuel</dt>
                 <dd class="font-medium <?php echo e($produit->estStockBas() ? 'text-red-600' : 'text-green-700'); ?>">
                     <?php echo e($produit->quantite_stock); ?> <?php echo e($produit->unite); ?>

                 </dd>
            </div>
            <div><dt class="text-gray-500">Seuil alerte</dt>
                 <dd class="font-medium"><?php echo e($produit->seuil_alerte); ?> <?php echo e($produit->unite); ?></dd></div>
            <div><dt class="text-gray-500">Prix unitaire</dt>
                 <dd class="font-medium"><?php echo e(number_format($produit->prix, 0, ',', ' ')); ?> FCFA</dd></div>
            <div><dt class="text-gray-500">État stock</dt>
                 <dd>
                     <?php if($produit->estStockBas()): ?>
                         <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs">Stock bas</span>
                     <?php else: ?>
                         <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">OK</span>
                     <?php endif; ?>
                 </dd>
            </div>
        </dl>
        <div class="mt-6 flex gap-3">
            <a href="<?php echo e(route('admin.produits.edit', $produit)); ?>"
               class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                      hover:bg-blue-700 hover:shadow-lg transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="<?php echo e(route('admin.mouvements.create')); ?>"
               class="inline-flex items-center gap-2 bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                      hover:bg-green-800 hover:shadow-lg transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Mouvement stock
            </a>
        </div>
    </div>

    
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Derniers mouvements</h2>
        <?php $__empty_1 = true; $__currentLoopData = $produit->mouvements()->latest()->take(8)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mvt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="flex justify-between items-center text-sm py-2 border-b last:border-0">
            <span class="<?php echo e($mvt->type == 'entree' ? 'text-green-700' : 'text-red-600'); ?>">
                <?php echo e($mvt->type == 'entree' ? '⬆️' : '⬇️'); ?> <?php echo e($mvt->quantite); ?> <?php echo e($produit->unite); ?>

            </span>
            <span class="text-gray-400 text-xs"><?php echo e($mvt->date->format('d/m/Y')); ?></span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-gray-400 text-sm">Aucun mouvement.</p>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\produits\show.blade.php ENDPATH**/ ?>