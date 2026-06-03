
<?php $__env->startSection('title', 'Soins'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🩺 Soins</h1>
    <a href="<?php echo e(route('admin.soins.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Enregistrer un soin
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Animal</th>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Produit utilisé</th>
                <th class="px-4 py-3 text-left">Intervenant</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $soins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">
                    <?php echo e($soin->animal->nom ?? $soin->animal->espece->nom); ?>

                </td>
                <td class="px-4 py-3"><?php echo e($soin->date->format('d/m/Y')); ?></td>
                <td class="px-4 py-3"><?php echo e(ucfirst(str_replace('_', ' ', $soin->type_intervention))); ?></td>
                <td class="px-4 py-3"><?php echo e($soin->produit_utilise ?? '—'); ?></td>
                <td class="px-4 py-3"><?php echo e($soin->user->name); ?></td>
                <td class="px-4 py-3">
                    <a href="<?php echo e(route('admin.soins.show', $soin)); ?>"
                       class="text-blue-600 hover:underline text-xs mr-2">Voir</a>
                    <a href="<?php echo e(route('admin.soins.edit', $soin)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun soin enregistré.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($soins->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/soins/index.blade.php ENDPATH**/ ?>