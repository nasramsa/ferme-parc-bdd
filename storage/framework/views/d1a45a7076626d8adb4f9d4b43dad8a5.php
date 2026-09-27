
<?php $__env->startSection('title', 'Espèces & Races'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800"> Espèces & Races</h1>
    <a href="<?php echo e(route('admin.especes.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter une espèce
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Espèce</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Races</th>
                <th class="px-4 py-3 text-left">Animaux</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $especes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $espece): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium"><?php echo e($espece->nom); ?></td>
                <td class="px-4 py-3"><?php echo e($espece->categorie->nom); ?></td>
                <td class="px-4 py-3"><?php echo e($espece->races->count()); ?></td>
                <td class="px-4 py-3"><?php echo e($espece->animaux->count()); ?></td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="<?php echo e(route('admin.especes.show', $espece)); ?>"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <a href="<?php echo e(route('admin.especes.edit', $espece)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    <?php if($espece->animaux->count() == 0): ?>
                    <form method="POST" action="<?php echo e(route('admin.especes.destroy', $espece)); ?>"
                          onsubmit="return confirm('Supprimer cette espèce ?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Aucune espèce.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\especes\index.blade.php ENDPATH**/ ?>