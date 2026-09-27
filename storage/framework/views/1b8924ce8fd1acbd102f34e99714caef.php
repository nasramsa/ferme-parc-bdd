
<?php $__env->startSection('title', 'Détail mission'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.missions.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Mission — <?php echo e($mission->destination); ?></h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium"><?php echo e(ucfirst(str_replace('_',' ',$mission->type))); ?></dd></div>
        <div><dt class="text-gray-500">Date prévue</dt><dd class="font-medium"><?php echo e($mission->date_prevue->format('d/m/Y')); ?></dd></div>
        <div><dt class="text-gray-500">Départ</dt><dd class="font-medium"><?php echo e($mission->lieu_depart ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Destination</dt><dd class="font-medium"><?php echo e($mission->destination); ?></dd></div>
        <div><dt class="text-gray-500">Responsable</dt><dd class="font-medium"><?php echo e($mission->responsable->name); ?></dd></div>
        <div><dt class="text-gray-500">Animal</dt><dd class="font-medium"><?php echo e($mission->animal?->nom ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Statut</dt>
            <dd><span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700">
                <?php echo e(ucfirst($mission->statut)); ?>

            </span></dd>
        </div>
        <?php if($mission->demande): ?>
        <div><dt class="text-gray-500">Demande liée</dt>
             <dd><a href="<?php echo e(route('admin.demandes.show', $mission->demande)); ?>"
                    class="text-blue-600 hover:underline">
                 #<?php echo e($mission->demande->id); ?> — <?php echo e($mission->demande->client->nom); ?>

             </a></dd>
        </div>
        <?php endif; ?>
        <div class="col-span-2"><dt class="text-gray-500">Notes</dt><dd class="font-medium"><?php echo e($mission->notes ?? '—'); ?></dd></div>
    </dl>

    <div class="mt-6 flex gap-3">
        <?php if($mission->statut == 'planifie'): ?>
        <form method="POST" action="<?php echo e(route('admin.missions.effectuee', $mission)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
                 Marquer effectuée
            </button>
        </form>
        <?php endif; ?>
        <a href="<?php echo e(route('admin.missions.edit', $mission)); ?>"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                  hover:bg-blue-700 hover:shadow-lg transition duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Modifier
        </a>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\missions\show.blade.php ENDPATH**/ ?>