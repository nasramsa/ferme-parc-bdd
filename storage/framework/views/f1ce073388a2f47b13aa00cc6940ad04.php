
<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">Notifications</h1>

<div class="bg-white rounded-xl shadow divide-y max-w-3xl">
    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="px-6 py-4 flex justify-between items-start
                <?php echo e($notif->read_at ? 'opacity-60' : 'bg-green-50'); ?>">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 mt-1">
                <?php if($notif->read_at): ?>
                    <div class="w-2 h-2 rounded-full bg-gray-300 mt-1.5"></div>
                <?php else: ?>
                    <div class="w-3 h-3 rounded-full bg-green-500 mt-1"></div>
                <?php endif; ?>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-800">
                    <?php echo e($notif->data['message'] ?? 'Nouvelle notification'); ?>

                </p>
                <?php if(isset($notif->data['date'])): ?>
                    <p class="text-xs text-gray-500 mt-0.5">Date : <?php echo e($notif->data['date']); ?></p>
                <?php endif; ?>
                <p class="text-xs text-gray-400 mt-1"><?php echo e($notif->created_at->diffForHumans()); ?></p>
            </div>
        </div>
        <?php if(isset($notif->data['visite_id'])): ?>
        <a href="<?php echo e(route('admin.visites.show', $notif->data['visite_id'])); ?>"
           class="text-blue-600 text-xs hover:underline ml-4 shrink-0 mt-1">
            Voir la visite →
        </a>
        <?php endif; ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="px-6 py-12 text-center text-gray-400">
        <div class="w-8 h-8 rounded-full bg-gray-200 mx-auto mb-2"></div>
        <p class="text-sm">Aucune notification.</p>
    </div>
    <?php endif; ?>
</div>

<div class="mt-4 max-w-3xl"><?php echo e($notifications->links()); ?></div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/notifications.blade.php ENDPATH**/ ?>