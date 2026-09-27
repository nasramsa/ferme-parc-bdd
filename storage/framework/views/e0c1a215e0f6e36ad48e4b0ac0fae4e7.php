
<?php $__env->startSection('title', 'Détail mouvement'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.mouvements.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Mouvement de stock</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-md">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Date</dt><dd class="font-medium"><?php echo e($mouvement->date->format('d/m/Y')); ?></dd></div>
        <div><dt class="text-gray-500">Produit</dt><dd class="font-medium"><?php echo e($mouvement->produit->nom); ?></dd></div>
        <div><dt class="text-gray-500">Type</dt>
             <dd><span class="px-2 py-0.5 rounded text-xs
                 <?php echo e($mouvement->type == 'entree' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
                 <?php echo e($mouvement->type == 'entree' ? '⬆️ Entrée' : '⬇️ Sortie'); ?>

             </span></dd>
        </div>
        <div><dt class="text-gray-500">Quantité</dt>
             <dd class="font-medium"><?php echo e($mouvement->quantite); ?> <?php echo e($mouvement->produit->unite); ?></dd></div>
        <div><dt class="text-gray-500">Motif</dt><dd class="font-medium"><?php echo e($mouvement->motif ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Enregistré par</dt><dd class="font-medium"><?php echo e($mouvement->user->name); ?></dd></div>
    </dl>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\mouvements\show.blade.php ENDPATH**/ ?>