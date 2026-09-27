
<?php $__env->startSection('title', 'Fiche employé'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="<?php echo e(route('admin.employes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            <?php echo e($employe->nom); ?> <?php echo e($employe->prenom); ?>

        </h1>
        <p class="text-gray-500 text-sm"><?php echo e($employe->role); ?></p>
    </div>
    <div class="flex gap-3">
        <a href="<?php echo e(route('admin.employes.edit', $employe)); ?>"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                  hover:bg-blue-700 hover:shadow-lg transition duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Modifier
        </a>
        <form method="POST" action="<?php echo e(route('admin.employes.destroy', $employe)); ?>"
              onsubmit="return confirm('Supprimer cet employé ?')">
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
</div>

<div class="bg-white rounded-xl shadow p-6 max-w-md">
    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Nom complet</dt>
             <dd class="font-medium"><?php echo e($employe->nom); ?> <?php echo e($employe->prenom); ?></dd></div>
        <div><dt class="text-gray-500">Poste</dt>
             <dd class="font-medium"><?php echo e($employe->role); ?></dd></div>
        <div><dt class="text-gray-500">Contact</dt>
             <dd class="font-medium"><?php echo e($employe->contact ?? '—'); ?></dd></div>
        <div><dt class="text-gray-500">Compte système</dt>
             <dd class="font-medium">
                 <?php if($employe->user): ?>
                     <?php echo e($employe->user->name); ?><br>
                     <span class="text-xs text-gray-400"><?php echo e($employe->user->email); ?></span>
                 <?php else: ?>
                     <span class="text-gray-400">Aucun compte lié</span>
                 <?php endif; ?>
             </dd>
        </div>
    </dl>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\employes\show.blade.php ENDPATH**/ ?>