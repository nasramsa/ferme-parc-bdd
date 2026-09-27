
<?php $__env->startSection('title', 'Catégories'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Catégories</h1>
    <a href="<?php echo e(route('admin.categories.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter une catégorie
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-left">Espèces</th>
                <th class="px-4 py-3 text-left">Animaux</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium"><?php echo e($cat->nom); ?></td>
                <td class="px-4 py-3 text-gray-500"><?php echo e($cat->description ?? '—'); ?></td>
                <td class="px-4 py-3"><?php echo e($cat->especes_count); ?></td>
                <td class="px-4 py-3"><?php echo e($cat->animaux_count); ?></td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="<?php echo e(route('admin.categories.edit', $cat)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    <?php if($cat->animaux_count == 0 && $cat->especes_count == 0): ?>
                    <form method="POST"
                          action="<?php echo e(route('admin.categories.destroy', $cat)); ?>"
                          onsubmit="return confirm('Supprimer ?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                    Aucune catégorie.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\categories\index.blade.php ENDPATH**/ ?>