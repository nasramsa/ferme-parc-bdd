
<?php $__env->startSection('title', 'Galerie de la ferme'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Galerie de la ferme</h1>
        <p class="text-sm text-gray-500 mt-1">Photos affichées sur la vitrine publique</p>
    </div>
    <a href="<?php echo e(route('admin.galerie.create')); ?>"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium
              hover:bg-green-800 transition">
        + Ajouter une photo
    </a>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    <?php $__empty_1 = true; $__currentLoopData = $galeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="bg-white rounded-2xl shadow overflow-hidden group">
        <div class="relative">
            <img src="<?php echo e($photo->getPhotoUrl()); ?>"
                 alt="<?php echo e($photo->titre ?? ''); ?>"
                 class="w-full h-48 object-cover group-hover:scale-105
                        transition-transform duration-300">
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100
                        transition flex items-center justify-center">
                <form method="POST"
                      action="<?php echo e(route('admin.galerie.destroy', $photo)); ?>"
                      onsubmit="return confirm('Supprimer cette photo ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
            <?php if(!$photo->active): ?>
            <span class="absolute top-2 right-2 bg-gray-800/70 text-white text-xs
                         px-2 py-0.5 rounded-full">
                Masquée
            </span>
            <?php endif; ?>
        </div>
        <div class="p-3">
            <p class="font-medium text-sm text-gray-800 truncate">
                <?php echo e($photo->titre ?? 'Sans titre'); ?>

            </p>
            <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full mt-1 inline-block">
                <?php echo e(ucfirst($photo->categorie)); ?>

            </span>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-span-4 py-16 text-center text-gray-400">
        <p class="text-sm text-gray-500 mb-3">Aucune photo dans la galerie.</p>
        <p class="text-sm">Aucune photo dans la galerie.</p>
        <a href="<?php echo e(route('admin.galerie.create')); ?>"
           class="inline-block mt-3 bg-green-700 text-white px-4 py-2
                  rounded-xl text-sm hover:bg-green-800 transition">
            + Ajouter la première photo
        </a>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/galerie/index.blade.php ENDPATH**/ ?>