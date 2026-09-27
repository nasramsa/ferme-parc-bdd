
<?php $__env->startSection('title', 'Fiche Client'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex justify-between items-start flex-wrap gap-3">
    <div>
        <a href="<?php echo e(route('admin.clients.index')); ?>"
           class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            <?php echo e($client->nom_complet); ?>

        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Inscrit le <?php echo e($client->created_at->format('d/m/Y')); ?>

        </p>
    </div>
    <div class="flex gap-3 flex-wrap">
        <a href="<?php echo e(route('admin.clients.edit', $client)); ?>"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-blue-700 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Modifier
        </a>
        <form method="POST" action="<?php echo e(route('admin.clients.destroy', $client)); ?>"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="inline-flex items-center gap-2 bg-red-600 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-red-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Supprimer
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Coordonnées</h2>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-gray-500">Type</dt>
                    <dd class="font-medium mt-0.5">
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium <?php echo e($client->type === 'particulier' ? 'bg-green-100 text-green-700' : ($client->type === 'professionnel' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700')); ?>">
                            <?php echo e(ucfirst($client->type)); ?>

                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Téléphone</dt>
                    <dd class="font-medium text-gray-900"><?php echo e($client->contact ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Adresse / Ville</dt>
                    <dd class="font-medium text-gray-900"><?php echo e($client->adresse ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Email</dt>
                    <dd class="font-medium text-gray-900"><?php echo e($client->email ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Notes internes</dt>
                    <dd class="font-medium text-gray-700 mt-1 whitespace-pre-wrap"><?php echo e($client->notes ?? 'Aucune note.'); ?></dd>
                </div>
            </dl>
        </div>
    </div>

    
    <div class="lg:col-span-2 space-y-6">
        
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Achats (<?php echo e($client->ventes->count()); ?>)</h2>
            <?php if($client->ventes->count() > 0): ?>
                <ul class="divide-y text-sm">
                    <?php $__currentLoopData = $client->ventes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="py-3 flex justify-between">
                        <div>
                            <span class="font-medium"><?php echo e($vente->date->format('d/m/Y')); ?></span>
                            <span class="text-gray-500 block">
                                <?php echo e($vente->type_vente === 'animal' ? 'Animal: ' . $vente->animal?->nom : 'Produit: ' . $vente->produit?->nom); ?>

                                (Qté: <?php echo e($vente->quantite); ?>)
                            </span>
                        </div>
                        <div class="font-bold text-gray-900">
                            <?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA
                        </div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <p class="text-gray-500 text-sm">Aucun achat enregistré.</p>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Demandes (<?php echo e($client->demandes->count()); ?>)</h2>
            <?php if($client->demandes->count() > 0): ?>
                <ul class="divide-y text-sm">
                    <?php $__currentLoopData = $client->demandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="py-3 flex justify-between">
                        <div>
                            <a href="<?php echo e(route('admin.demandes.show', $demande)); ?>" class="font-medium text-blue-600 hover:underline">
                                <?php echo e(ucfirst(str_replace('_', ' ', $demande->type))); ?>

                            </a>
                            <span class="text-gray-500 block"><?php echo e(Str::limit($demande->objet, 50)); ?></span>
                        </div>
                        <div>
                            <?php
                                $statusColors = [
                                    'recue' => 'bg-gray-100 text-gray-600',
                                    'en_cours' => 'bg-blue-100 text-blue-600',
                                    'traitee' => 'bg-green-100 text-green-600',
                                    'cloturee' => 'bg-green-100 text-green-600',
                                ];
                            ?>
                            <span class="px-2 py-1 rounded text-xs <?php echo e($statusColors[$demande->statut] ?? 'bg-gray-100'); ?>">
                                <?php echo e(ucfirst(str_replace('_', ' ', $demande->statut))); ?>

                            </span>
                        </div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php else: ?>
                <p class="text-gray-500 text-sm">Aucune demande enregistrée.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\clients\show.blade.php ENDPATH**/ ?>