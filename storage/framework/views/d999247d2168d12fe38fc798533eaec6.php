
<?php $__env->startSection('title', 'Mouvements de stock'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Mouvements de stock</h1>
    <a href="<?php echo e(route('admin.mouvements.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Enregistrer un mouvement
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Produit</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Quantité</th>
                <th class="px-4 py-3 text-left">Motif</th>
                <th class="px-4 py-3 text-left">Enregistré par</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $mouvements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mvt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><?php echo e($mvt->date->format('d/m/Y')); ?></td>
                <td class="px-4 py-3 font-medium"><?php echo e($mvt->produit->nom); ?></td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded text-xs
                        <?php echo e($mvt->type == 'entree' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
                        <?php echo e($mvt->type == 'entree' ? '⬆️ Entrée' : '⬇️ Sortie'); ?>

                    </span>
                </td>
                <td class="px-4 py-3"><?php echo e($mvt->quantite); ?> <?php echo e($mvt->produit->unite); ?></td>
                <td class="px-4 py-3"><?php echo e($mvt->motif ?? '—'); ?></td>
                <td class="px-4 py-3"><?php echo e($mvt->user->name); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun mouvement.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($mouvements->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\mouvements\index.blade.php ENDPATH**/ ?>