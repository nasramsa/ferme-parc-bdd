
<?php $__env->startSection('title', 'Détail vente'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <a href="<?php echo e(route('admin.ventes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Détail de la vente</h1>
    </div>
    
    <a href="<?php echo e(route('admin.ventes.facture.pdf', $vente)); ?>"
       class="inline-flex items-center gap-2 bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm font-medium shadow"
       target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v10a2 2 0 01-2 2z" />
        </svg>
        Télécharger la Facture PDF
    </a>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-xl">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">N° Facture</dt><dd class="font-medium"><?php echo e($vente->numeroFacture()); ?></dd></div>
        <div><dt class="text-gray-500">Date</dt><dd class="font-medium"><?php echo e($vente->date->format('d/m/Y')); ?></dd></div>
        <div><dt class="text-gray-500">Type</dt><dd class="font-medium"><?php echo e(ucfirst($vente->type_vente)); ?></dd></div>
        <div><dt class="text-gray-500">Article</dt>
            <dd class="font-medium"><?php echo e($vente->animal?->nom ?? $vente->produit?->nom ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Client</dt>
            <dd class="font-medium"><?php echo e($vente->client?->nom ?? 'Anonyme'); ?></dd></div>
        <div><dt class="text-gray-500">Quantité</dt><dd class="font-medium"><?php echo e($vente->quantite); ?></dd></div>
        <div><dt class="text-gray-500">Prix unitaire (catalogue)</dt>
            <dd class="font-medium"><?php echo e(number_format($vente->prix, 0, ',', ' ')); ?> FCFA</dd></div>
        <div><dt class="text-gray-500">Enregistré par</dt><dd class="font-medium"><?php echo e($vente->user->name); ?></dd></div>
    </dl>

    
    <div class="mt-5 border-t pt-4">
        <div class="flex justify-between py-1 text-sm">
            <span class="text-gray-500">Total</span>
            <span class="font-medium text-gray-900"><?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA</span>
        </div>
        <div class="flex justify-between py-1 text-sm">
            <span class="text-gray-500">Acompte versé</span>
            <span class="text-gray-700"><?php echo e(number_format($vente->acompte ?? 0, 0, ',', ' ')); ?> FCFA</span>
        </div>
        <div class="flex justify-between py-2 border-t mt-1 font-bold text-base">
            <span class="text-green-800">Reliquat (Solde à payer)</span>
            <span class="text-green-800"><?php echo e(number_format($vente->calculerSoldeAPayer(), 0, ',', ' ')); ?> FCFA</span>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\ventes\show.blade.php ENDPATH**/ ?>