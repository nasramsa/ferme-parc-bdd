
<?php $__env->startSection('title', 'Fiche animal'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6 flex justify-between items-start flex-wrap gap-3">
    <div>
        <a href="<?php echo e(route('admin.animaux.index')); ?>"
           class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            <?php echo e($animal->nom ?? ($animal->espece?->nom ?? 'Animal')); ?>

        </h1>
        <p class="text-gray-500 text-sm mt-1">
            <?php echo e($animal->espece?->nom ?? '—'); ?> ·
            <?php echo e($animal->race?->nom ?? 'Race non précisée'); ?>

        </p>
    </div>
    <div class="flex gap-3 flex-wrap">
        <a href="<?php echo e(route('admin.animaux.pdf', $animal)); ?>"
           class="inline-flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                  hover:bg-gray-800 hover:shadow-lg transition duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
            </svg>
            PDF
        </a>
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
        <a href="<?php echo e(route('admin.animaux.edit', $animal)); ?>"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                  hover:bg-blue-700 hover:shadow-lg transition duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Modifier
        </a>
        <?php endif; ?>
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
        <form method="POST"
              action="<?php echo e(route('admin.animaux.destroy', $animal)); ?>"
              onsubmit="return confirm('Supprimer cet animal définitivement ?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="inline-flex items-center gap-2 bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium 
                          hover:bg-red-700 hover:shadow-lg transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                🗑️ Supprimer
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    
    <div class="lg:col-span-2 space-y-6">

        
        <?php $photoPrincipale = $animal->medias->where('type','photo')->where('est_principale',true)->first(); ?>
        <?php if($photoPrincipale): ?>
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <img src="<?php echo e(asset('storage/' . $photoPrincipale->path)); ?>"
                 alt="<?php echo e($animal->nom ?? $animal->espece?->nom); ?>"
                 class="w-full h-64 object-cover"
                 onerror="this.src='/images/placeholder-animal.jpg'">
        </div>
        <?php endif; ?>

        
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">
                Informations générales
            </h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div>
                    <dt class="text-gray-500">Catégorie</dt>
                    <dd class="font-medium"><?php echo e($animal->categorie?->nom ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Espèce</dt>
                    <dd class="font-medium"><?php echo e($animal->espece?->nom ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Race</dt>
                    <dd class="font-medium"><?php echo e($animal->race?->nom ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Sexe</dt>
                    <dd class="font-medium"><?php echo e(ucfirst($animal->sexe)); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Date d'entrée</dt>
                    <dd class="font-medium"><?php echo e($animal->date_entree?->format('d/m/Y') ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Pays d'origine</dt>
                    <dd class="font-medium"><?php echo e($animal->pays_origine ?? '—'); ?></dd>
                </div>
                <div>
                    <dt class="text-gray-500">Statut</dt>
                    <dd>
                        <?php
                            $couleurs = [
                                'disponible'   => 'bg-green-100 text-green-700',
                                'vendu'        => 'bg-gray-100 text-gray-600',
                                'en_soin'      => 'bg-yellow-100 text-yellow-700',
                                'decede'       => 'bg-red-100 text-red-700',
                                'sur_commande' => 'bg-blue-100 text-blue-700',
                            ];
                        ?>
                        <span class="px-2 py-0.5 rounded text-xs
                            <?php echo e($couleurs[$animal->statut] ?? 'bg-gray-100 text-gray-600'); ?>">
                            <?php echo e(ucfirst(str_replace('_', ' ', $animal->statut))); ?>

                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-gray-500">Vitrine</dt>
                    <dd><?php echo e($animal->disponible_vitrine ? '✅ Visible' : '❌ Masqué'); ?></dd>
                </div>
            </dl>
        </div>

        
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-semibold text-gray-800">Soins</h2>
                <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|veterinaire')): ?>
                <a href="<?php echo e(route('admin.soins.create', ['animal_id' => $animal->id])); ?>"
                   class="bg-green-700 text-white px-3 py-1 rounded text-xs hover:bg-green-800">
                    + Ajouter
                </a>
                <?php endif; ?>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $animal->soins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="border-b last:border-0 py-3 text-sm">
                <div class="flex justify-between">
                    <span class="font-medium">
                        <?php echo e(ucfirst(str_replace('_', ' ', $soin->type_intervention))); ?>

                    </span>
                    <span class="text-gray-400"><?php echo e($soin->date->format('d/m/Y')); ?></span>
                </div>
                <?php if($soin->produit_utilise): ?>
                <p class="text-gray-500 mt-1"><?php echo e($soin->produit_utilise); ?></p>
                <?php endif; ?>
                <?php if($soin->observations): ?>
                <p class="text-gray-500 mt-1"><?php echo e($soin->observations); ?></p>
                <?php endif; ?>
                <p class="text-xs text-gray-400 mt-1">Par <?php echo e($soin->user?->name ?? 'Inconnu'); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400 text-sm">Aucun soin enregistré.</p>
            <?php endif; ?>
        </div>

    </div>

    
    <div class="space-y-6">

        
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin|superviseur')): ?>
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Changer le statut</h2>
            <form method="POST" action="<?php echo e(route('admin.animaux.statut', $animal->id)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <select name="statut"
                        class="w-full border rounded-lg px-3 py-2 text-sm mb-3
                               focus:ring-2 focus:ring-green-500">
                    <?php $__currentLoopData = ['disponible','vendu','en_soin','decede','sur_commande']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s); ?>" <?php echo e($animal->statut == $s ? 'selected' : ''); ?>>
                        <?php echo e(ucfirst(str_replace('_', ' ', $s))); ?>

                    </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit"
                        class="w-full bg-green-700 text-white py-2 rounded-lg text-sm
                               hover:bg-green-800">
                    Mettre à jour
                </button>
            </form>
        </div>
        <?php endif; ?>

        
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-3">Vitrine publique</h2>
            <p class="text-sm text-gray-500 mb-3">
                <?php echo e($animal->disponible_vitrine
                    ? 'Cet animal est visible sur la vitrine.'
                    : 'Cet animal est masqué sur la vitrine.'); ?>

            </p>
            <form method="POST" action="<?php echo e(route('admin.animaux.vitrine', $animal->id)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button type="submit"
                        class="w-full text-white py-2 rounded-lg text-sm
                        <?php echo e($animal->disponible_vitrine
                            ? 'bg-red-500 hover:bg-red-600'
                            : 'bg-blue-600 hover:bg-blue-700'); ?>">
                    <?php echo e($animal->disponible_vitrine
                        ? '🙈 Retirer de la vitrine'
                        : '👁️ Publier sur la vitrine'); ?>

                </button>
            </form>
        </div>
        <?php endif; ?>

    </div>

</div>


<div class="bg-white rounded-xl shadow p-6 mt-6">
    <h2 class="text-base font-semibold text-gray-800 mb-4">📸 Galerie photos</h2>

    <?php if($animal->medias->where('type','photo')->count() > 0): ?>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
        <?php $__currentLoopData = $animal->medias->where('type','photo'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="relative group">
            <img src="<?php echo e(Storage::url($photo->path)); ?>"
                 alt=""
                 class="w-full h-32 object-cover rounded-lg">
            <?php if($photo->est_principale): ?>
            <span class="absolute top-1 left-1 bg-green-600 text-white text-xs
                         px-2 py-0.5 rounded">
                Principale
            </span>
            <?php endif; ?>
            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0
                        group-hover:opacity-100 transition rounded-lg
                        flex items-center justify-center gap-2">
                <?php if(!$photo->est_principale): ?>
                <form method="POST"
                      action="<?php echo e(route('admin.medias.principale', $photo->id)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="bg-green-600 text-white text-xs px-2 py-1 rounded">
                        Principale
                    </button>
                </form>
                <?php endif; ?>
                <form method="POST"
                      action="<?php echo e(route('admin.medias.destroy', $photo->id)); ?>"
                      onsubmit="return confirm('Supprimer cette photo ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="bg-red-600 text-white text-xs px-2 py-1 rounded">
                        🗑️
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <p class="text-gray-400 text-sm mb-4">Aucune photo dans la galerie.</p>
    <?php endif; ?>

    
    <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
    <form method="POST"
          action="<?php echo e(route('admin.animaux.medias.store', $animal->id)); ?>"
          enctype="multipart/form-data"
          class="border-t pt-4 flex gap-3 items-end flex-wrap">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="type" value="photo">
        <div>
            <label class="text-xs text-gray-600 block mb-1">
                Ajouter une photo à la galerie
            </label>
            <input type="file" name="fichier" accept="image/*"
                   class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="text-xs text-gray-600 block mb-1">Titre (optionnel)</label>
            <input type="text" name="titre"
                   class="border rounded-lg px-3 py-2 text-sm w-40">
        </div>
        <button type="submit"
                class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
            Ajouter
        </button>
    </form>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/animaux/show.blade.php ENDPATH**/ ?>