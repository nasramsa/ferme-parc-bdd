
<?php $__env->startSection('title', 'Ordres de mission'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🚗 Ordres de mission</h1>
    <a href="<?php echo e(route('admin.missions.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Nouvelle mission
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date prévue</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Destination</th>
                <th class="px-4 py-3 text-left">Responsable</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $missions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><?php echo e($mission->date_prevue->format('d/m/Y')); ?></td>
                <td class="px-4 py-3"><?php echo e(ucfirst(str_replace('_',' ',$mission->type))); ?></td>
                <td class="px-4 py-3 font-medium"><?php echo e($mission->destination); ?></td>
                <td class="px-4 py-3"><?php echo e($mission->responsable->name); ?></td>
                <td class="px-4 py-3">
                    <?php
                        $c = ['planifie'=>'bg-blue-100 text-blue-700','en_cours'=>'bg-yellow-100 text-yellow-700',
                              'effectue'=>'bg-green-100 text-green-700','annule'=>'bg-red-100 text-red-700'];
                    ?>
                    <span class="px-2 py-0.5 rounded text-xs <?php echo e($c[$mission->statut] ?? ''); ?>">
                        <?php echo e(ucfirst($mission->statut)); ?>

                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="<?php echo e(route('admin.missions.show', $mission)); ?>"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <?php if($mission->statut == 'planifie'): ?>
                    <form method="POST" action="<?php echo e(route('admin.missions.effectuee', $mission)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="text-green-600 hover:underline text-xs">Marquer effectuée</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune mission.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($missions->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/missions/index.blade.php ENDPATH**/ ?>