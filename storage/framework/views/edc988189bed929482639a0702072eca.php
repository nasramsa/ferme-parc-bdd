
<?php $__env->startSection('title', 'Utilisateurs'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Utilisateurs</h1>
    <a href="<?php echo e(route('admin.users.create')); ?>"
       class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 text-sm">
        + Ajouter un utilisateur
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">Rôle</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50 <?php echo e($user->id === auth()->id() ? 'bg-green-50' : ''); ?>">
                <td class="px-4 py-3 font-medium">
                    <?php echo e($user->name); ?>

                    <?php if($user->id === auth()->id()): ?>
                        <span class="text-xs text-green-600 ml-1">(vous)</span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3"><?php echo e($user->email); ?></td>
                <td class="px-4 py-3">
                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                        <?php echo e($user->getRoleNames()->first() ?? '—'); ?>

                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="<?php echo e(route('admin.users.show', $user)); ?>"
                       class="text-blue-600 hover:underline text-xs">Voir</a>
                    <a href="<?php echo e(route('admin.users.edit', $user)); ?>"
                       class="text-yellow-600 hover:underline text-xs">Modifier</a>
                    <?php if($user->id !== auth()->id()): ?>
                    <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>"
                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="text-red-600 hover:underline text-xs">Supprimer</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-400">Aucun utilisateur.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4"><?php echo e($users->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\users\index.blade.php ENDPATH**/ ?>