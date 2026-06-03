
<?php $__env->startSection('title', 'Galerie — Ferme Parc BDD'); ?>

<?php $__env->startSection('content'); ?>

<div class="bg-green-900 text-white py-16 px-8 text-center">
    <h1 class="text-4xl font-bold">Notre galerie</h1>
    <p class="text-green-200 mt-3 max-w-xl mx-auto">
        Découvrez la beauté de notre ferme parc en images
    </p>
</div>

<div class="max-w-6xl mx-auto px-8 py-16">

    <?php if($galeries->isEmpty()): ?>
    <p class="text-center text-gray-400">Galerie en cours de construction.</p>
    <?php else: ?>

    <?php $__currentLoopData = $galeries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categorie => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-8 flex items-center gap-3">
            <span class="w-1 h-8 bg-green-600 rounded-full inline-block"></span>
            <?php echo e(ucfirst($categorie)); ?>

        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="group relative overflow-hidden rounded-2xl shadow-md cursor-pointer"
                 onclick="ouvrirModal('<?php echo e($photo->getPhotoUrl()); ?>', '<?php echo e(addslashes($photo->titre ?? '')); ?>', '<?php echo e(addslashes($photo->description ?? '')); ?>')">
                <img src="<?php echo e($photo->getPhotoUrl()); ?>"
                     alt="<?php echo e($photo->titre ?? ''); ?>"
                     class="w-full h-64 object-cover group-hover:scale-110
                            transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent
                            opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <?php if($photo->titre): ?>
                        <p class="text-white font-medium text-sm"><?php echo e($photo->titre); ?></p>
                        <?php endif; ?>
                        <?php if($photo->description): ?>
                        <p class="text-gray-300 text-xs mt-1"><?php echo e($photo->description); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endif; ?>

</div>


<div id="modal" class="fixed inset-0 bg-black/90 z-50 hidden"
     onclick="fermerModal()">
    <div class="absolute inset-0 flex items-center justify-center p-4"
         onclick="event.stopPropagation()">
        <div class="max-w-4xl w-full">
            <button onclick="fermerModal()"
                    class="absolute top-4 right-4 text-white text-3xl hover:text-gray-300">×</button>
            <img id="modal-img" src="" alt=""
                 class="w-full max-h-screen object-contain rounded-xl">
            <div class="mt-3 text-center">
                <p id="modal-titre" class="text-white font-medium"></p>
                <p id="modal-desc" class="text-gray-400 text-sm mt-1"></p>
            </div>
        </div>
    </div>
</div>

<script>
function ouvrirModal(url, titre, desc) {
    document.getElementById('modal-img').src = url;
    document.getElementById('modal-titre').textContent = titre;
    document.getElementById('modal-desc').textContent = desc;
    document.getElementById('modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function fermerModal() {
    document.getElementById('modal').classList.add('hidden');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') fermerModal();
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/galerie.blade.php ENDPATH**/ ?>