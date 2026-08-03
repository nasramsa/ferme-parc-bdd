
<?php $__env->startSection('title', 'Animaux'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Animaux</h1>
        <p class="text-sm text-gray-500 mt-1"><?php echo e($animaux->total()); ?> animal(s) enregistré(s)</p>
    </div>
    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
    <a href="<?php echo e(route('admin.animaux.create')); ?>"
       class="inline-flex items-center gap-2 bg-green-700 text-white px-5 py-2.5
              rounded-xl hover:bg-green-800 text-sm font-medium transition shadow-sm">
        + Ajouter un animal
    </a>
    <?php endif; ?>
</div>


<form method="GET"
      class="bg-white rounded-2xl shadow p-4 mb-6 flex gap-3 flex-wrap items-center">
    <select name="categorie"
            class="border border-gray-200 rounded-xl px-3 py-2 text-sm
                   focus:ring-2 focus:ring-green-500 bg-white">
        <option value="">Toutes catégories</option>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat->id); ?>"
                    <?php echo e(request('categorie') == $cat->id ? 'selected' : ''); ?>>
                <?php echo e($cat->nom); ?>

            </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="statut"
            class="border border-gray-200 rounded-xl px-3 py-2 text-sm
                   focus:ring-2 focus:ring-green-500 bg-white">
        <option value="">Tous statuts</option>
        <?php $__currentLoopData = ['disponible','vendu','en_soin','decede','sur_commande']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($s); ?>" <?php echo e(request('statut') == $s ? 'selected' : ''); ?>>
            <?php echo e(ucfirst(str_replace('_',' ',$s))); ?>

        </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <input type="text" name="search" value="<?php echo e(request('search')); ?>"
           placeholder="Rechercher..."
           class="border border-gray-200 rounded-xl px-3 py-2 text-sm
                  focus:ring-2 focus:ring-green-500 flex-1 min-w-40">
    <button type="submit"
            class="bg-green-700 text-white px-4 py-2 rounded-xl text-sm
                   font-medium hover:bg-green-800 transition">
        Filtrer
    </button>
    <?php if(request()->hasAny(['categorie','statut','search'])): ?>
    <a href="<?php echo e(route('admin.animaux.index')); ?>"
       class="text-gray-400 text-sm hover:text-gray-600">
        Réinitialiser
    </a>
    <?php endif; ?>
</form>


<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-green-800 text-white text-xs uppercase tracking-wide">
                <th class="px-4 py-3 text-left">Photo</th>
                <th class="px-4 py-3 text-left">Nom</th>
                <th class="px-4 py-3 text-left">Espèce</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Sexe</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Vitrine</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php $__empty_1 = true; $__currentLoopData = $animaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $animal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $photo = $animal->medias
                    ->where('type','photo')
                    ->where('est_principale', true)
                    ->first()
                    ?? $animal->medias->where('type','photo')->first();

                $couleurs = [
                    'disponible'   => 'bg-green-100 text-green-700',
                    'vendu'        => 'bg-gray-100 text-gray-500',
                    'en_soin'      => 'bg-yellow-100 text-yellow-700',
                    'decede'       => 'bg-red-100 text-red-700',
                    'sur_commande' => 'bg-blue-100 text-blue-700',
                ];
            ?>
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3">
                    <?php if($photo): ?>
                        <img src="<?php echo e($photo->getUrl()); ?>"
                             alt=""
                             class="w-12 h-12 rounded-xl object-cover">
                    <?php else: ?>
                        <div class="w-12 h-12 rounded-xl bg-gray-100 flex items-center
                                    justify-center text-gray-300 text-lg">
                            📷
                        </div>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 font-semibold text-gray-800">
                    <?php echo e($animal->nom ?? '—'); ?>

                </td>
                <td class="px-4 py-3 text-gray-600"><?php echo e($animal->espece->nom); ?></td>
                <td class="px-4 py-3 text-gray-600"><?php echo e($animal->categorie->nom); ?></td>
                <td class="px-4 py-3 text-gray-600"><?php echo e(ucfirst($animal->sexe)); ?></td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        <?php echo e($couleurs[$animal->statut] ?? 'bg-gray-100 text-gray-500'); ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $animal->statut))); ?>

                    </span>
                </td>
                <td class="px-4 py-3">
                    <span class="<?php echo e($animal->disponible_vitrine ? 'text-green-600' : 'text-gray-300'); ?>">
                        <?php echo e($animal->disponible_vitrine ? '✅' : '❌'); ?>

                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-1.5">
                        <a href="<?php echo e(route('admin.animaux.show', $animal->id)); ?>"
                           class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 text-blue-700
                                  rounded-lg text-xs font-medium hover:bg-blue-100 transition">
                            Voir
                        </a>
                        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
                        <a href="<?php echo e(route('admin.animaux.edit', $animal->id)); ?>"
                           class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700
                                  rounded-lg text-xs font-medium hover:bg-amber-100 transition">
                            Modifier
                        </a>
                        <?php endif; ?>
                        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
                        <form method="POST"
                              action="<?php echo e(route('admin.animaux.destroy', $animal->id)); ?>"
                              onsubmit="return confirm('Supprimer cet animal ?')"
                              class="inline">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit"
                                    class="inline-flex items-center px-2.5 py-1.5 bg-red-50
                                           text-red-700 rounded-lg text-xs font-medium
                                           hover:bg-red-100 transition">
                                Supprimer
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="8" class="px-4 py-16 text-center">
                    <p class="text-gray-400 text-sm">Aucun animal trouvé.</p>
                    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
                    <a href="<?php echo e(route('admin.animaux.create')); ?>"
                       class="inline-block mt-3 bg-green-700 text-white px-4 py-2
                              rounded-xl text-sm hover:bg-green-800 transition">
                        + Ajouter le premier animal
                    </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="p-4 border-t border-gray-100">
        <?php echo e($animaux->withQueryString()->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/animaux/index.blade.php ENDPATH**/ ?>