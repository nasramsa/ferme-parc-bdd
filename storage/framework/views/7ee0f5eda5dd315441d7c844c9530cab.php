
<?php $__env->startSection('title', 'À propos — Ferme Parc BDD'); ?>

<?php $__env->startSection('content'); ?>


<div class="bg-green-900 text-white py-20 px-8 text-center">
    <h1 class="text-4xl font-bold">À propos de nous</h1>
    <p class="text-green-200 mt-3 max-w-xl mx-auto">
        Découvrez l'histoire et la mission de la Ferme Parc BDD
    </p>
</div>

<div class="max-w-5xl mx-auto px-8 py-16">

    <?php if($sections->isEmpty()): ?>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
        <div>
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Notre histoire</h2>
            <p class="text-gray-600 leading-relaxed">
                La Ferme Parc BDD est un espace unique dédié à l'élevage et à la
                préservation d'espèces animales remarquables. Fondée avec passion,
                notre ferme accueille paons, zèbres, autruches et bien d'autres
                espèces dans un cadre naturel exceptionnel.
            </p>
        </div>
        <div class="bg-green-50 rounded-2xl h-64 flex items-center justify-center">
            <p class="text-gray-400 text-sm">Photo de la ferme</p>
        </div>
    </div>

    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
        <?php $__currentLoopData = [
            ['chiffre' => \App\Models\Animal::count(), 'label' => 'Animaux'],
            ['chiffre' => \App\Models\Categorie::count(), 'label' => 'Catégories'],
            ['chiffre' => \App\Models\Espece::count(), 'label' => 'Espèces'],
            ['chiffre' => \App\Models\Visite::where('statut','effectuee')->count(), 'label' => 'Visites effectuées'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl shadow p-6 text-center">
            <p class="text-4xl font-bold text-green-700"><?php echo e($stat['chiffre']); ?></p>
            <p class="text-gray-500 text-sm mt-1"><?php echo e($stat['label']); ?></p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php else: ?>

    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nomSection => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="mb-16">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-12
                    <?php echo e($index % 2 !== 0 ? 'md:flex-row-reverse' : ''); ?>">
            <?php if($section->photo): ?>
            <div class="<?php echo e($index % 2 !== 0 ? 'md:order-2' : ''); ?>">
                <img src="<?php echo e($section->getPhotoUrl()); ?>"
                     alt="<?php echo e($section->titre); ?>"
                     class="w-full h-72 object-cover rounded-2xl shadow-lg">
            </div>
            <?php endif; ?>
            <div class="<?php echo e($section->photo && $index % 2 !== 0 ? 'md:order-1' : ''); ?>

                        <?php echo e(!$section->photo ? 'md:col-span-2' : ''); ?>">
                <span class="text-green-600 text-sm font-medium uppercase tracking-wide">
                    <?php echo e(ucfirst($nomSection)); ?>

                </span>
                <h2 class="text-2xl font-bold text-gray-800 mt-2 mb-4">
                    <?php echo e($section->titre); ?>

                </h2>
                <p class="text-gray-600 leading-relaxed"><?php echo e($section->contenu); ?></p>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-8">
        <?php $__currentLoopData = [
            ['chiffre' => \App\Models\Animal::count(), 'label' => 'Animaux', 'icon' => '🐄'],
            ['chiffre' => \App\Models\Espece::count(), 'label' => 'Espèces', 'icon' => '🔬'],
            ['chiffre' => \App\Models\Visite::where('statut','effectuee')->count(), 'label' => 'Visites', 'icon' => '🗓️'],
            ['chiffre' => \App\Models\Animal::where('disponible_vitrine',true)->count(), 'label' => 'Disponibles', 'icon' => '✅'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="bg-white rounded-2xl shadow p-6 text-center border border-gray-50">
            <p class="text-3xl mb-1"><?php echo e($stat['icon']); ?></p>
            <p class="text-3xl font-bold text-green-700"><?php echo e($stat['chiffre']); ?></p>
            <p class="text-gray-500 text-sm mt-1"><?php echo e($stat['label']); ?></p>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php endif; ?>

    
    <div class="mt-16 bg-green-900 rounded-2xl p-10 text-center text-white">
        <h3 class="text-2xl font-bold mb-3">Venez nous rendre visite !</h3>
        <p class="text-green-200 mb-6">
            Planifiez votre visite et découvrez nos animaux en personne.
        </p>
        <a href="<?php echo e(route('vitrine.contact')); ?>"
           class="bg-white text-green-900 px-8 py-3 rounded-full font-semibold
                  hover:bg-green-100 transition">
            Prendre rendez-vous
        </a>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/apropos.blade.php ENDPATH**/ ?>