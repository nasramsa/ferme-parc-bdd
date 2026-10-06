
<?php $__env->startSection('title', 'Ajouter une photo'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.galerie.index')); ?>"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Ajouter une photo</h1>
</div>

<form method="POST" action="<?php echo e(route('admin.galerie.store')); ?>"
      enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow p-6 max-w-xl">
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
            <label class="block text-sm font-medium text-gray-700 mb-2">Photo *</label>
            <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center
                        hover:border-green-400 transition cursor-pointer"
                 onclick="document.getElementById('photo-input').click()">
                <div id="preview-box">
                    <p class="text-gray-400 text-sm">Cliquez pour choisir une photo</p>
                    <p class="text-gray-300 text-xs mt-1">JPG, PNG, WEBP — max 5MB</p>
                </div>
                <img id="preview-img" src="" alt=""
                     class="hidden w-full h-48 object-cover rounded-lg mt-2">
            </div>
            <input type="file" name="photo" id="photo-input"
                   accept="image/*" class="hidden" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Titre</label>
            <input type="text" name="titre" value="<?php echo e(old('titre')); ?>"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="2"
                      class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('description')); ?></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
                <select name="categorie"
                        class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                    <option value="ferme">La ferme</option>
                    <option value="paysage">Paysage</option>
                    <option value="evenements">Événements</option>
                    <option value="equipe">Notre équipe</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ordre</label>
                <input type="number" name="ordre" value="<?php echo e(old('ordre', 0)); ?>" min="0"
                       class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="active" value="1" id="active" checked
                   class="rounded border-gray-300 text-green-600">
            <label for="active" class="text-sm text-gray-700">Visible sur la vitrine</label>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2.5 rounded-xl hover:bg-green-800
                       text-sm font-medium transition">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.galerie.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm">Annuler</a>
    </div>
</form>

<script>
document.getElementById('photo-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-box').classList.add('hidden');
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/galerie/create.blade.php ENDPATH**/ ?>