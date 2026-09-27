
<?php $__env->startSection('title', 'FAQ'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800"> FAQ</h1>
    <a href="<?php echo e(route('admin.faqs.create')); ?>"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium
              hover:bg-green-800 transition">
        + Ajouter une question
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white text-xs uppercase tracking-wide">
            <tr>
                <th class="px-4 py-3 text-left">Question</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Ordre</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium max-w-sm">
                    <?php echo e(\Illuminate\Support\Str::limit($faq->question, 60)); ?>

                </td>
                <td class="px-4 py-3"><?php echo e($faq->categorie); ?></td>
                <td class="px-4 py-3"><?php echo e($faq->ordre); ?></td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        <?php echo e($faq->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'); ?>">
                        <?php echo e($faq->active ? 'Active' : 'Inactive'); ?>

                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-1.5">
                        <a href="<?php echo e(route('admin.faqs.edit', $faq)); ?>"
                           class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700
                                  rounded-lg text-xs font-medium hover:bg-amber-100 transition">
                            Modifier
                        </a>
                        <form method="POST"
                              action="<?php echo e(route('admin.faqs.destroy', $faq)); ?>"
                              onsubmit="return confirm('Supprimer ?')"
                              class="inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700
                                           rounded-lg text-xs font-medium hover:bg-red-100 transition">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="px-4 py-12 text-center text-gray-400">
                    Aucune FAQ. Commencez par en ajouter une.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\faqs\index.blade.php ENDPATH**/ ?>