
<?php $__env->startSection('title', 'Visites'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">🗓️ Visites</h1>
    <div class="flex gap-2">
        <a href="<?php echo e(route('admin.visites.planning.pdf')); ?>"
           class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-800">
            📄 Planning PDF
        </a>
        <a href="<?php echo e(route('admin.visites.create')); ?>"
           class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
            + Nouvelle visite
        </a>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Groupe</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Personnes</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $visites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium"><?php echo e($visite->nom_groupe); ?></td>
                <td class="px-4 py-3"><?php echo e(ucfirst($visite->type_visiteur)); ?></td>
                <td class="px-4 py-3"><?php echo e($visite->date->format('d/m/Y')); ?></td>
                <td class="px-4 py-3"><?php echo e($visite->nombre_personnes); ?></td>
                <td class="px-4 py-3">
                    <?php
                        $c = ['en_attente'=>'bg-yellow-100 text-yellow-700','confirmee'=>'bg-green-100 text-green-700',
                              'effectuee'=>'bg-blue-100 text-blue-700','annulee'=>'bg-red-100 text-red-700'];
                    ?>
                    <span class="px-2 py-0.5 rounded text-xs <?php echo e($c[$visite->statut] ?? ''); ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $visite->statut))); ?>

                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2 flex-wrap">
                    <a href="<?php echo e(route('admin.visites.show', $visite)); ?>"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
                    <?php if($visite->statut == 'en_attente'): ?>
                    <form method="POST" action="<?php echo e(route('admin.visites.confirmer', $visite)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="text-green-600 hover:underline text-xs">Confirmer</button>
                    </form>
                    <?php endif; ?>
                    <?php if(in_array($visite->statut, ['en_attente','confirmee'])): ?>
                    <form method="POST" action="<?php echo e(route('admin.visites.annuler', $visite)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button class="text-red-600 hover:underline text-xs">Annuler</button>
                    </form>
                    <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Aucune visite.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($visites->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/visites/index.blade.php ENDPATH**/ ?>