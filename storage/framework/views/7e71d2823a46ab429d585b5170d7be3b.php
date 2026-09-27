<?php $__env->startSection('title', 'Modifier le client'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.clients.index')); ?>"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier le client : <?php echo e($client->nom_complet); ?></h1>
</div>

<form method="POST" action="<?php echo e(route('admin.clients.update', $client)); ?>"
      class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom (ou Raison sociale) *</label>
            <input type="text" name="nom" value="<?php echo e(old('nom', $client->nom)); ?>" required
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
            <input type="text" name="prenom" value="<?php echo e(old('prenom', $client->prenom)); ?>"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contact (Téléphone)</label>
            <input type="text" name="contact" value="<?php echo e(old('contact', $client->contact)); ?>"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="<?php echo e(old('email', $client->email)); ?>"
                   placeholder="ex: client@gmail.com"
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Adresse / Ville</label>
            <input type="text" name="adresse" value="<?php echo e(old('adresse', $client->adresse)); ?>"
                   placeholder="ex: Dakar, Thiès, Mbour..."
                   class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Type de client *</label>
            <select name="type" required
                    class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="particulier" <?php echo e(old('type', $client->type) == 'particulier' ? 'selected' : ''); ?>>Particulier</option>
                <option value="professionnel" <?php echo e(old('type', $client->type) == 'professionnel' ? 'selected' : ''); ?>>Professionnel</option>
                <option value="etablissement" <?php echo e(old('type', $client->type) == 'etablissement' ? 'selected' : ''); ?>>Établissement</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes internes</label>
            <textarea name="notes" rows="3"
                      class="w-full border rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('notes', $client->notes)); ?></textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 text-sm font-medium transition">
            Mettre à jour
        </button>
        <a href="<?php echo e(route('admin.clients.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-medium">
            Annuler
        </a>
    </div>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\clients\edit.blade.php ENDPATH**/ ?>