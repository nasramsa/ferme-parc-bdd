<?php $__env->startSection('title', 'Gestion À Propos'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Sections À Propos</h1>
        <p class="text-gray-500 text-sm mt-1">Gérez le contenu de la page À Propos de la vitrine.</p>
    </div>
    <a href="<?php echo e(route('admin.apropos.create')); ?>"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-green-800 transition">
        + Ajouter une section
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-left text-sm whitespace-nowrap">
        <thead class="bg-gray-50 text-gray-600 border-b">
            <tr>
                <th class="px-6 py-4 font-medium">Ordre</th>
                <th class="px-6 py-4 font-medium">Titre</th>
                <th class="px-6 py-4 font-medium">Section</th>
                <th class="px-6 py-4 font-medium">Photo</th>
                <th class="px-6 py-4 font-medium text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4"><?php echo e($section->ordre); ?></td>
                <td class="px-6 py-4 font-medium text-gray-900"><?php echo e($section->titre); ?></td>
                <td class="px-6 py-4">
                    <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">
                        <?php echo e(ucfirst($section->section)); ?>

                    </span>
                </td>
                <td class="px-6 py-4">
                    <?php if($section->photo): ?>
                        <img src="<?php echo e(asset('storage/' . $section->photo)); ?>" alt="" class="w-10 h-10 object-cover rounded">
                    <?php else: ?>
                        <span class="text-gray-400 text-xs">—</span>
                    <?php endif; ?>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-3">
                        <a href="<?php echo e(route('admin.apropos.edit', $section)); ?>"
                           class="text-blue-600 hover:text-blue-800" title="Modifier">
                            ✏️
                        </a>
                        <form method="POST" action="<?php echo e(route('admin.apropos.destroy', $section)); ?>"
                              onsubmit="return confirm('Supprimer cette section ?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="text-red-600 hover:text-red-800" title="Supprimer">
                                🗑️
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                    Aucune section trouvée. <a href="<?php echo e(route('admin.apropos.create')); ?>" class="text-green-600 hover:underline">Ajouter une section</a>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/apropos/index.blade.php ENDPATH**/ ?>