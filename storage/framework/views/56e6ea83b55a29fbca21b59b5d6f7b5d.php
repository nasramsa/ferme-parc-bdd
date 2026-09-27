
<?php $__env->startSection('title', 'Employés'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800"> Employés</h1>
    <a href="<?php echo e(route('admin.employes.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un employé
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Prénom</th>
                <th class="px-4 py-3 text-left">Poste</th>
                <th class="px-4 py-3 text-left">Contact</th>
                <th class="px-4 py-3 text-left">Compte système</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $employes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium"><?php echo e($employe->nom); ?></td>
                <td class="px-4 py-3"><?php echo e($employe->prenom ?? '—'); ?></td>
                <td class="px-4 py-3"><?php echo e($employe->role); ?></td>
                <td class="px-4 py-3"><?php echo e($employe->contact ?? '—'); ?></td>
                <td class="px-4 py-3">
                    <?php if($employe->user): ?>
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                            <?php echo e($employe->user->name); ?>

                        </span>
                    <?php else: ?>
                        <span class="text-gray-400 text-xs">—</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="<?php echo e(route('admin.employes.show', $employe)); ?>"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <a href="<?php echo e(route('admin.employes.edit', $employe)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    <form method="POST" action="<?php echo e(route('admin.employes.destroy', $employe)); ?>"
                          onsubmit="return confirm('Supprimer ?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucun employé.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($employes->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\employes\index.blade.php ENDPATH**/ ?>