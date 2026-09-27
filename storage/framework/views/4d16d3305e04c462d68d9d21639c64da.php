
<?php $__env->startSection('title', 'Nouvelle mission'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.missions.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Créer un ordre de mission</h1>
</div>

<form method="POST" action="<?php echo e(route('admin.missions.store')); ?>"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <?php echo csrf_field(); ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type *</label>
            <select name="type" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <?php $__currentLoopData = ['livraison_animal','recuperation_aeroport','deplacement_admin','autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php echo e(old('type') == $t ? 'selected' : ''); ?>>
                        <?php echo e(ucfirst(str_replace('_',' ',$t))); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date prévue *</label>
            <input type="date" name="date_prevue" value="<?php echo e(old('date_prevue')); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Lieu de départ</label>
            <input type="text" name="lieu_depart" value="<?php echo e(old('lieu_depart', 'Bayakh, Ferme Parc BDD')); ?>"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Destination *</label>
            <input type="text" name="destination" value="<?php echo e(old('destination')); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Responsable *</label>
            <select name="responsable_id" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($admin->id); ?>" <?php echo e(old('responsable_id') == $admin->id ? 'selected' : ''); ?>>
                        <?php echo e($admin->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Animal concerné</label>
            <select name="animal_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Aucun</option>
                <?php $__currentLoopData = $animaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $animal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($animal->id); ?>" <?php echo e(old('animal_id') == $animal->id ? 'selected' : ''); ?>>
                        <?php echo e($animal->nom ?? $animal->espece->nom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Demande liée</label>
            <select name="demande_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Aucune</option>
                <?php $__currentLoopData = $demandes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demande): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($demande->id); ?>"
                            <?php echo e((old('demande_id') ?? $demandeId) == $demande->id ? 'selected' : ''); ?>>
                        #<?php echo e($demande->id); ?> — <?php echo e($demande->client->nom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea name="notes" rows="2"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('notes')); ?></textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Créer la mission
        </button>
        <a href="<?php echo e(route('admin.missions.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\missions\create.blade.php ENDPATH**/ ?>