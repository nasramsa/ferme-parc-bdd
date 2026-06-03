
<?php $__env->startSection('title', 'Détail vente'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.ventes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Détail de la vente</h1>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Date</dt><dd class="font-medium"><?php echo e($vente->date->format('d/m/Y')); ?></dd></div>
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium"><?php echo e(ucfirst($vente->type_vente)); ?></dd></div>
        <div><dt class="text-gray-500">Article</dt>
            <dd class="font-medium"><?php echo e($vente->animal?->nom ?? $vente->produit?->nom ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Client</dt>
            <dd class="font-medium"><?php echo e($vente->client?->nom ?? 'Anonyme'); ?></dd></div>
        <div><dt class="text-gray-500">Quantité</dt><dd class="font-medium"><?php echo e($vente->quantite); ?></dd></div>
        <div><dt class="text-gray-500">Prix unitaire</dt>
            <dd class="font-medium"><?php echo e(number_format($vente->prix, 0, ',', ' ')); ?> FCFA</dd></div>
        <div><dt class="text-gray-500">Total</dt>
            <dd class="font-bold text-green-700 text-base">
                <?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA
            </dd></div>
        <div><dt class="text-gray-500">Enregistré par</dt><dd class="font-medium"><?php echo e($vente->user->name); ?></dd></div>
    </dl>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/ventes/show.blade.php ENDPATH**/ ?>