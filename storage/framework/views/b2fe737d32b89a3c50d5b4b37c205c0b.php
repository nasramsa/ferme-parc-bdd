
<?php $__env->startSection('title', 'Produits'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📦 Produits & Stock</h1>
    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
    <a href="<?php echo e(route('admin.produits.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un produit
    </a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Type</th>
                <th class="px-4 py-3 text-left">Stock</th>
                <th class="px-4 py-3 text-left">Seuil alerte</th>
                <th class="px-4 py-3 text-left">Prix unitaire</th>
                <th class="px-4 py-3 text-left">État</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50 <?php echo e($produit->estStockBas() ? 'bg-red-50' : ''); ?>">
                <td class="px-4 py-3 font-medium"><?php echo e($produit->nom); ?></td>
                <td class="px-4 py-3"><?php echo e($produit->type ?? '—'); ?></td>
                <td class="px-4 py-3"><?php echo e($produit->quantite_stock); ?> <?php echo e($produit->unite); ?></td>
                <td class="px-4 py-3"><?php echo e($produit->seuil_alerte); ?> <?php echo e($produit->unite); ?></td>
                <td class="px-4 py-3"><?php echo e(number_format($produit->prix, 0, ',', ' ')); ?> FCFA</td>
                <td class="px-4 py-3">
                    <?php if($produit->estStockBas()): ?>
                        <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded text-xs">Stock bas</span>
                    <?php else: ?>
                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">OK</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="<?php echo e(route('admin.produits.edit', $produit)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
                    <form method="POST" action="<?php echo e(route('admin.produits.destroy', $produit)); ?>"
                          onsubmit="return confirm('Supprimer ?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Aucun produit.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($produits->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/produits/index.blade.php ENDPATH**/ ?>