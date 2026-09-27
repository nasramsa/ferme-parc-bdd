
<?php $__env->startSection('title', 'Modifier utilisateur'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.users.show', $user)); ?>"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier — <?php echo e($user->name); ?></h1>
</div>

<form method="POST" action="<?php echo e(route('admin.users.update', $user)); ?>"
      enctype="multipart/form-data"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        
        <div class="md:col-span-2 flex items-center gap-6">
            <div class="w-20 h-20 rounded-full overflow-hidden bg-green-100
                        flex items-center justify-center text-4xl" id="preview-container">
                <?php if($user->photo): ?>
                    <img id="preview-img"
                         src="<?php echo e(Storage::url($user->photo)); ?>"
                         alt="" class="w-full h-full object-cover">
                    <span id="preview-placeholder" class="hidden"></span>
                <?php else: ?>
                    <span id="preview-placeholder"></span>
                    <img id="preview-img" src="" alt="" class="hidden w-full h-full object-cover">
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Changer la photo
                </label>
                <input type="file" name="photo" id="photo-input" accept="image/*"
                       class="text-sm text-gray-500">
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input type="text" name="name"
                   value="<?php echo e(old('name', $user->name)); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input type="email" name="email"
                   value="<?php echo e(old('email', $user->email)); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nouveau mot de passe
                <span class="text-gray-400 font-normal">(vide = inchangé)</span>
            </label>
            <input type="password" name="password"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Rôle *</label>
            <select name="role" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($role->name); ?>"
                            <?php echo e($user->hasRole($role->name) ? 'selected' : ''); ?>>
                        <?php echo e(ucfirst($role->name)); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="<?php echo e(route('admin.users.show', $user)); ?>"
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
            document.getElementById('preview-placeholder').classList.add('hidden');
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\users\edit.blade.php ENDPATH**/ ?>