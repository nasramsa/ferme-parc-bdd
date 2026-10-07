<?php $__env->startSection('title', 'Détail vente ' . $vente->numeroFacture()); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <a href="<?php echo e(route('admin.ventes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour aux ventes</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">Vente <?php echo e($vente->numeroFacture()); ?></h1>
        <p class="text-gray-500 text-sm">Effectuée le <?php echo e($vente->date->format('d/m/Y')); ?> par <?php echo e($vente->user->name ?? 'Admin'); ?></p>
    </div>
    
    <a href="<?php echo e(route('admin.ventes.facture.pdf', $vente)); ?>"
       class="inline-flex items-center gap-2 bg-green-700 text-white px-5 py-2.5 rounded-xl hover:bg-green-800 text-sm font-medium shadow transition"
       target="_blank">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v10a2 2 0 01-2 2z" />
        </svg>
        Télécharger la Facture PDF
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    
    <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
        <h2 class="text-base font-semibold text-gray-800 mb-4">Articles facturés</h2>

        <div class="overflow-x-auto border border-gray-100 rounded-lg">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 text-xs">
                    <tr>
                        <th class="py-2.5 px-3">Désignation</th>
                        <th class="py-2.5 px-3">Type</th>
                        <th class="py-2.5 px-3 text-right">Prix Unitaire</th>
                        <th class="py-2.5 px-3 text-center">Quantité</th>
                        <th class="py-2.5 px-3 text-right">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php $__empty_1 = true; $__currentLoopData = $vente->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="py-3 px-3 font-medium text-gray-900"><?php echo e($ligne->designation); ?></td>
                        <td class="py-3 px-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium <?php echo e($ligne->type_article === 'animal' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800'); ?>">
                                <?php echo e(ucfirst($ligne->type_article)); ?>

                            </span>
                        </td>
                        <td class="py-3 px-3 text-right text-gray-600"><?php echo e(number_format($ligne->prix_unitaire, 0, ',', ' ')); ?> FCFA</td>
                        <td class="py-3 px-3 text-center text-gray-700"><?php echo e(number_format($ligne->quantite, 0, ',', ' ')); ?></td>
                        <td class="py-3 px-3 text-right font-bold text-gray-900"><?php echo e(number_format($ligne->sous_total, 0, ',', ' ')); ?> FCFA</td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td class="py-3 px-3 font-medium text-gray-900"><?php echo e($vente->animal?->nom ?? $vente->produit?->nom ?? 'Article'); ?></td>
                        <td class="py-3 px-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                <?php echo e(ucfirst($vente->type_vente)); ?>

                            </span>
                        </td>
                        <td class="py-3 px-3 text-right text-gray-600"><?php echo e(number_format($vente->prix, 0, ',', ' ')); ?> FCFA</td>
                        <td class="py-3 px-3 text-center text-gray-700"><?php echo e($vente->quantite); ?></td>
                        <td class="py-3 px-3 text-right font-bold text-gray-900"><?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="space-y-6">
        
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-3">Client</h2>
            <?php if($vente->client): ?>
                <p class="font-medium text-gray-900"><?php echo e($vente->client->prenom); ?> <?php echo e($vente->client->nom); ?></p>
                <p class="text-xs text-gray-500 mt-1">Contact : <?php echo e($vente->client->contact ?? '—'); ?></p>
                <p class="text-xs text-gray-500">Adresse : <?php echo e($vente->client->adresse ?? '—'); ?></p>
                <p class="text-xs text-gray-500">Email : <?php echo e($vente->client->email ?? '—'); ?></p>
            <?php else: ?>
                <p class="text-gray-500 text-sm">Client au comptant / Anonyme</p>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-3">Règlement</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between py-1 border-b border-gray-100">
                    <dt class="text-gray-500">Total Facturé</dt>
                    <dd class="font-bold text-gray-900"><?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA</dd>
                </div>
                <div class="flex justify-between py-1 border-b border-gray-100">
                    <dt class="text-gray-500">Acompte perçu</dt>
                    <dd class="font-medium text-gray-700"><?php echo e(number_format($vente->acompte ?? 0, 0, ',', ' ')); ?> FCFA</dd>
                </div>
                <div class="flex justify-between py-2 font-bold text-base">
                    <dt class="text-green-800">Solde à payer</dt>
                    <dd class="text-green-800"><?php echo e(number_format($vente->calculerSoldeAPayer(), 0, ',', ' ')); ?> FCFA</dd>
                </div>
            </dl>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/ventes/show.blade.php ENDPATH**/ ?>