
<?php $__env->startSection('title', 'Modifier mission'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.missions.show', $mission)); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier la mission</h1>
</div>

<form method="POST" action="<?php echo e(route('admin.missions.update', $mission)); ?>"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date prévue *</label>
            <input type="date" name="date_prevue"
                   value="<?php echo e(old('date_prevue', $mission->date_prevue->format('Y-m-d'))); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Destination *</label>
            <input type="text" name="destination"
                   value="<?php echo e(old('destination', $mission->destination)); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
            <select name="statut" class="w-full border rounded-lg px-3 py-2 text-sm">
                <?php $__currentLoopData = ['planifie','en_cours','effectue','annule']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e($mission->statut == $s ? 'selected' : ''); ?>>
                        <?php echo e(ucfirst($s)); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
            <textarea name="notes" rows="2"
                      class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"><?php echo e(old('notes', $mission->notes)); ?></textarea>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.missions.show', $mission)); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\missions\edit.blade.php ENDPATH**/ ?>