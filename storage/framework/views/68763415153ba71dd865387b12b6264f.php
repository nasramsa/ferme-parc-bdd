
<?php $__env->startSection('title', 'Demandes'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Demandes</h1>
    <a href="<?php echo e(route('admin.demandes.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Nouvelle demande
    </a>
</div>

<form method="GET" class="bg-white rounded-xl shadow p-4 mb-6 flex gap-3">
    <select name="statut" class="border rounded-lg px-3 py-2 text-sm">
        <option value="">Tous statuts</option>
        <?php $__currentLoopData = ['recue','en_cours','traitee','cloturee']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($s); ?>" <?php echo e(request('statut') == $s ? 'selected' : ''); ?>>
                <?php echo e(ucfirst(str_replace('_',' ',$s))); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">Filtrer</button>
    <a href="<?php echo e(route('admin.demandes.index')); ?>" class="text-gray-500 px-3 py-2 text-sm hover:underline">Réinitialiser</a>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Client</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Mission</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $demandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3"><?php echo e($demande->date_reception->format('d/m/Y')); ?></td>
                <td class="px-4 py-3 font-medium"><?php echo e($demande->client->nom); ?></td>
                <td class="px-4 py-3"><?php echo e(ucfirst(str_replace('_',' ',$demande->type))); ?></td>
                <td class="px-4 py-3">
                    <?php
                        $c = ['recue'=>'bg-yellow-100 text-yellow-700','en_cours'=>'bg-blue-100 text-blue-700',
                              'traitee'=>'bg-green-100 text-green-700','cloturee'=>'bg-gray-100 text-gray-600'];
                    ?>
                    <span class="px-2 py-0.5 rounded text-xs <?php echo e($c[$demande->statut] ?? ''); ?>">
                        <?php echo e(ucfirst(str_replace('_',' ',$demande->statut))); ?>

                    </span>
                </td>
                <td class="px-4 py-3"><?php echo e($demande->ordreMission ? '✅' : '—'); ?></td>
                <td class="px-4 py-3">
                    <a href="<?php echo e(route('admin.demandes.show', $demande)); ?>"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune demande.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($demandes->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/demandes/index.blade.php ENDPATH**/ ?>