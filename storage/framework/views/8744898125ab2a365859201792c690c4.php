
<?php $__env->startSection('title', 'Profil utilisateur'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="<?php echo e(route('admin.users.index')); ?>"
           class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2"><?php echo e($user->name); ?></h1>
    </div>
    <a href="<?php echo e(route('admin.users.edit', $user)); ?>"
       class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
              hover:bg-blue-700 hover:shadow-lg transition duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Modifier
    </a>
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-md">

    
    <div class="flex items-center gap-6 mb-6 pb-6 border-b">
        <div class="w-20 h-20 rounded-full overflow-hidden bg-green-100 flex items-center justify-center text-4xl">
            <?php if($user->photo): ?>
                <img src="<?php echo e(Storage::url($user->photo)); ?>"
                     alt="<?php echo e($user->name); ?>"
                     class="w-full h-full object-cover">
            <?php else: ?>
                
            <?php endif; ?>
        </div>
        <div>
            <p class="font-bold text-lg text-gray-800"><?php echo e($user->name); ?></p>
            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">
                <?php echo e($user->getRoleNames()->first() ?? '—'); ?>

            </span>
        </div>
    </div>

    <dl class="space-y-3 text-sm">
        <div class="flex justify-between">
            <dt class="text-gray-500">Email</dt>
            <dd class="font-medium"><?php echo e($user->email); ?></dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-gray-500">Rôle</dt>
            <dd class="font-medium"><?php echo e(ucfirst($user->getRoleNames()->first())); ?></dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-gray-500">Membre depuis</dt>
            <dd class="font-medium"><?php echo e($user->created_at->format('d/m/Y')); ?></dd>
        </div>
    </dl>

    <?php if(auth()->id() !== $user->id): ?>
    <div class="mt-6 pt-4 border-t">
        <form method="POST" action="<?php echo e(route('admin.users.destroy', $user)); ?>"
              onsubmit="return confirm('Supprimer cet utilisateur ?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="inline-flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                          hover:bg-red-700 hover:shadow-lg transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                ️ Supprimer
            </button>
        </form>
    </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\users\show.blade.php ENDPATH**/ ?>