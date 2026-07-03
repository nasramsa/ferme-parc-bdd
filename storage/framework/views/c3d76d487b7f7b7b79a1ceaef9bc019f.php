
<?php $__env->startSection('title', 'Historique des activités'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Historique des activités</h1>
    <p class="text-gray-600 text-sm mt-2">Journal des actions effectuées dans le système</p>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-green-700 text-white">
                <tr>
                    <th class="px-6 py-4 text-left font-semibold">Date & Heure</th>
                    <th class="px-6 py-4 text-left font-semibold">Utilisateur</th>
                    <th class="px-6 py-4 text-left font-semibold">Action</th>
                    <th class="px-6 py-4 text-left font-semibold">Description</th>
                    <th class="px-6 py-4 text-left font-semibold">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $actionColors = [
                        'created' => 'bg-green-50 text-green-800',
                        'updated' => 'bg-blue-50 text-blue-800',
                        'deleted' => 'bg-red-50 text-red-800',
                        'login'   => 'bg-purple-50 text-purple-800',
                        'logout'  => 'bg-gray-50 text-gray-800',
                    ];
                    $badgeClass = $actionColors[$log->action] ?? 'bg-gray-50 text-gray-800';
                ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-600 whitespace-nowrap">
                        <?php echo e($log->created_at->format('d/m/Y H:i')); ?>

                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-green-600 flex items-center
                                        justify-center text-white text-xs font-bold">
                                <?php echo e($log->user ? strtoupper(substr($log->user->name, 0, 1)) : '?'); ?>

                            </div>
                            <span class="font-medium text-gray-800">
                                <?php echo e($log->user?->name ?? 'Système'); ?>

                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-3 py-1 rounded text-xs font-medium <?php echo e($badgeClass); ?>">
                            <?php echo e(ucfirst($log->action)); ?>

                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-700">
                        <?php echo e(Str::limit($log->description, 60)); ?>

                    </td>
                    <td class="px-6 py-4 text-gray-500 text-xs">
                        <?php echo e($log->ip ?? '—'); ?>

                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                        <p class="text-sm">Aucune activité enregistrée.</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($logs->hasPages()): ?>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <?php echo e($logs->links()); ?>

    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/logs/index.blade.php ENDPATH**/ ?>