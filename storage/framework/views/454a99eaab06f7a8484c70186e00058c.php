<?php $__env->startSection('title', 'Ajouter une section À Propos'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.apropos.index')); ?>"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Ajouter une section</h1>
</div>

<form method="POST" action="<?php echo e(route('admin.apropos.store')); ?>"
      enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    <?php echo csrf_field(); ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
            <input type="text" name="titre" value="<?php echo e(old('titre')); ?>" required
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Section (Identifiant) *</label>
            <input type="text" name="section" value="<?php echo e(old('section', 'histoire')); ?>" required
                   placeholder="Ex: histoire, equipe, mission..."
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contenu *</label>
            <textarea name="contenu" rows="6" required
                      class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('contenu')); ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Photo d'illustration (optionnelle)</label>
            <input type="file" name="photo" accept="image/*"
                   class="w-full border rounded-xl px-3 py-2 text-sm text-gray-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Ordre d'affichage</label>
            <input type="number" name="ordre" value="<?php echo e(old('ordre', 0)); ?>" min="0"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2.5 rounded-xl hover:bg-green-800 text-sm font-medium">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.apropos.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-medium">
            Annuler
        </a>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\apropos\create.blade.php ENDPATH**/ ?>