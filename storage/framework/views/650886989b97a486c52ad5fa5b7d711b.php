
<?php $__env->startSection('title', 'Modifier une espèce'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.especes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier — <?php echo e($espece->nom); ?></h1>
</div>

<form method="POST" action="<?php echo e(route('admin.especes.update', $espece)); ?>"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
            <input type="text" name="nom" value="<?php echo e(old('nom', $espece->nom)); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
            <select name="categorie_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>" <?php echo e($espece->categorie_id == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->nom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('description', $espece->description)); ?></textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.especes.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\especes\edit.blade.php ENDPATH**/ ?>