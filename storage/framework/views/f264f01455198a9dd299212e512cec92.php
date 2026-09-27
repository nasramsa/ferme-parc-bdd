
<?php $__env->startSection('title', 'Détail visite'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.visites.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2"><?php echo e($visite->nom_groupe); ?></h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium"><?php echo e(ucfirst($visite->type_visiteur)); ?></dd></div>
        <div><dt class="text-gray-500">Date</dt><dd class="font-medium"><?php echo e($visite->date->format('d/m/Y')); ?></dd></div>
        <div><dt class="text-gray-500">Personnes</dt><dd class="font-medium"><?php echo e($visite->nombre_personnes); ?></dd></div>
        <div><dt class="text-gray-500">Email</dt><dd class="font-medium"><?php echo e($visite->email_contact ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Statut</dt>
            <dd><span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">
                <?php echo e(ucfirst(str_replace('_',' ',$visite->statut))); ?>

            </span></dd>
        </div>
        <div><dt class="text-gray-500">Enregistré par</dt><dd class="font-medium"><?php echo e($visite->user->name); ?></dd></div>
    </dl>

    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
    <div class="mt-6 flex gap-3 flex-wrap">
        <?php if($visite->statut == 'en_attente'): ?>
        <form method="POST" action="<?php echo e(route('admin.visites.confirmer', $visite)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
                 Confirmer
            </button>
        </form>
        <?php endif; ?>
        <?php if($visite->statut == 'confirmee'): ?>
        <form method="POST" action="<?php echo e(route('admin.visites.effectuee', $visite)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                ️ Marquer effectuée
            </button>
        </form>
        <?php endif; ?>
        <?php if(in_array($visite->statut, ['en_attente','confirmee'])): ?>
        <form method="POST" action="<?php echo e(route('admin.visites.annuler', $visite)); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">
                 Annuler
            </button>
        </form>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\visites\show.blade.php ENDPATH**/ ?>