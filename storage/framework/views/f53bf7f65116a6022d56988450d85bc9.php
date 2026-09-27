
<?php $__env->startSection('title', 'Modifier un animal'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.animaux.show', $animal->id)); ?>"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">
        Modifier — <?php echo e($animal->nom ?? $animal->espece?->nom ?? 'Animal'); ?>

    </h1>
</div>

<form method="POST" action="<?php echo e(route('admin.animaux.update', $animal->id)); ?>"
      enctype="multipart/form-data"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Photo principale
            </label>
            <div class="flex items-center gap-4">
                <div class="w-32 h-32 rounded-xl bg-green-50 border-2 border-dashed border-green-300
                            flex items-center justify-center overflow-hidden">
                    <?php $photoPrincipale = $animal->medias->where('est_principale', true)->first(); ?>
                    <?php if($photoPrincipale): ?>
                        <img id="preview-img"
                             src="<?php echo e(asset('storage/' . $photoPrincipale->path)); ?>"
                             alt="" class="w-full h-full object-cover"
                             onerror="this.style.display='none'">
                    <?php else: ?>
                        <span id="preview-placeholder" class="text-4xl"></span>
                    <?php endif; ?>
                    <img id="preview-img" src="" alt=""
                         class="hidden w-full h-full object-cover">
                </div>
                <div>
                    <input type="file" name="photo" id="photo-input"
                           accept="image/*" class="text-sm text-gray-500">
                    <p class="text-xs text-gray-400 mt-1">
                        Laisser vide pour garder la photo actuelle
                    </p>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
            <input type="text" name="nom"
                   value="<?php echo e(old('nom', $animal->nom)); ?>"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie *</label>
            <select name="categorie_id" id="categorie_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->id); ?>"
                            <?php echo e($animal->categorie_id == $cat->id ? 'selected' : ''); ?>>
                        <?php echo e($cat->nom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Espèce *</label>
            <select name="espece_id" id="espece_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <?php $__currentLoopData = $especes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $espece): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($espece->id); ?>"
                            data-categorie="<?php echo e($espece->categorie_id); ?>"
                            <?php echo e($animal->espece_id == $espece->id ? 'selected' : ''); ?>>
                        <?php echo e($espece->nom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Race</label>
            <select name="race_id" id="race_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Aucune race</option>
                <?php $__currentLoopData = $especes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $espece): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $espece->races; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $race): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($race->id); ?>"
                                data-espece="<?php echo e($race->espece_id); ?>"
                                <?php echo e($animal->race_id == $race->id ? 'selected' : ''); ?>>
                            <?php echo e($race->nom); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sexe *</label>
            <select name="sexe" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="male" <?php echo e($animal->sexe == 'male' ? 'selected' : ''); ?>>Mâle</option>
                <option value="femelle" <?php echo e($animal->sexe == 'femelle' ? 'selected' : ''); ?>>Femelle</option>
                <option value="inconnu" <?php echo e($animal->sexe == 'inconnu' ? 'selected' : ''); ?>>Inconnu</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date d'entrée *</label>
            <input type="date" name="date_entree"
                   value="<?php echo e(old('date_entree', $animal->date_entree?->format('Y-m-d'))); ?>"
                   required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pays d'origine</label>
            <input type="text" name="pays_origine"
                   value="<?php echo e(old('pays_origine', $animal->pays_origine)); ?>"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Prix catalogue (FCFA)
                <span class="ml-1 text-xs font-normal text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                    Rempli automatiquement lors d'une vente
                </span>
            </label>
            <input type="number" name="prix" value="<?php echo e(old('prix', $animal->prix ?? 0)); ?>" step="1" min="0"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2 flex items-center gap-2 mt-2">
            <input type="checkbox" name="disponible_vitrine" value="1"
                   id="vitrine" <?php echo e($animal->disponible_vitrine ? 'checked' : ''); ?>

                   class="rounded border-gray-300 text-green-600">
            <label for="vitrine" class="text-sm text-gray-700">
                Publier sur la vitrine publique
            </label>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer les modifications
        </button>
        <a href="<?php echo e(route('admin.animaux.show', $animal->id)); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">
            Annuler
        </a>
    </div>
</form>

<script>
document.getElementById('photo-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const placeholder = document.getElementById('preview-placeholder');
            if (placeholder) placeholder.classList.add('hidden');
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\animaux\edit.blade.php ENDPATH**/ ?>