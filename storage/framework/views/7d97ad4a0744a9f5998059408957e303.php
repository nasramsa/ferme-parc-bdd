
<?php $__env->startSection('title', 'Modifier FAQ'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.faqs.index')); ?>"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier la FAQ</h1>
</div>

<form method="POST" action="<?php echo e(route('admin.faqs.update', $faq)); ?>"
      class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Question *</label>
            <input type="text" name="question"
                   value="<?php echo e(old('question', $faq->question)); ?>" required
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Réponse *</label>
            <textarea name="reponse" rows="5" required
                      class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('reponse', $faq->reponse)); ?></textarea>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
                <input type="text" name="categorie"
                       value="<?php echo e(old('categorie', $faq->categorie)); ?>"
                       class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ordre</label>
                <input type="number" name="ordre"
                       value="<?php echo e(old('ordre', $faq->ordre)); ?>" min="0"
                       class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
            </div>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="active" value="1" id="active"
                   <?php echo e($faq->active ? 'checked' : ''); ?>

                   class="rounded border-gray-300 text-green-600">
            <label for="active" class="text-sm text-gray-700">Visible sur la vitrine</label>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2.5 rounded-xl hover:bg-green-800 text-sm font-medium">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.faqs.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm">Annuler</a>
    </div>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\faqs\edit.blade.php ENDPATH**/ ?>