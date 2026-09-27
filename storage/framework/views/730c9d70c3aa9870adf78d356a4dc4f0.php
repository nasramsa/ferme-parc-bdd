
<?php $__env->startSection('title', 'Détail demande'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.demandes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Demande — <?php echo e($demande->client->nom); ?></h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
        <dl class="grid grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Client</dt><dd class="font-medium"><?php echo e($demande->client->nom); ?> <?php echo e($demande->client->prenom); ?></dd></div>
            <div><dt class="text-gray-500">Type</dt><dd class="font-medium"><?php echo e(ucfirst(str_replace('_',' ',$demande->type))); ?></dd></div>
            <div><dt class="text-gray-500">Date réception</dt><dd class="font-medium"><?php echo e($demande->date_reception->format('d/m/Y')); ?></dd></div>
            <div><dt class="text-gray-500">Statut</dt>
                <dd><span class="px-2 py-0.5 rounded text-xs bg-blue-100 text-blue-700">
                    <?php echo e(ucfirst(str_replace('_',' ',$demande->statut))); ?>

                </span></dd>
            </div>
            <div class="col-span-2"><dt class="text-gray-500">Objet</dt><dd class="font-medium"><?php echo e($demande->objet); ?></dd></div>
            <div class="col-span-2"><dt class="text-gray-500">Notes</dt><dd class="font-medium"><?php echo e($demande->notes ?? '—'); ?></dd></div>
        </dl>
    </div>

    <div class="space-y-4">
        
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
        <div class="bg-white rounded-xl shadow p-6 space-y-3">
            <h2 class="text-base font-semibold text-gray-800">Actions</h2>
            <?php if($demande->statut == 'recue'): ?>
            <form method="POST" action="<?php echo e(route('admin.demandes.prendreEnCharge', $demande)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button class="w-full bg-blue-600 text-white py-2 rounded-lg text-sm hover:bg-blue-700">
                    Prendre en charge
                </button>
            </form>
            <?php endif; ?>
            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
            <?php if($demande->statut != 'cloturee'): ?>
            <form method="POST" action="<?php echo e(route('admin.demandes.cloturer', $demande)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button class="w-full bg-gray-700 text-white py-2 rounded-lg text-sm hover:bg-gray-800">
                    Clôturer
                </button>
            </form>
            <?php endif; ?>
            <?php if(!$demande->ordreMission): ?>
            <a href="<?php echo e(route('admin.missions.create', ['demande_id' => $demande->id])); ?>"
               class="block w-full text-center bg-green-700 text-white py-2 rounded-lg text-sm hover:bg-green-800">
                + Créer un ordre de mission
            </a>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        
        <?php if($demande->ordreMission): ?>
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-3"> Mission liée</h2>
            <p class="text-sm text-gray-700"><?php echo e($demande->ordreMission->destination); ?></p>
            <p class="text-sm text-gray-500"><?php echo e($demande->ordreMission->date_prevue->format('d/m/Y')); ?></p>
            <a href="<?php echo e(route('admin.missions.show', $demande->ordreMission)); ?>"
               class="text-blue-600 text-xs hover:underline mt-2 block">Voir la mission →</a>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\demandes\show.blade.php ENDPATH**/ ?>