
<?php $__env->startSection('title', 'FAQ — Ferme Parc BDD'); ?>

<?php $__env->startSection('content'); ?>


<div class="bg-green-900 text-white py-16 px-8 text-center">
    <h1 class="text-4xl font-bold">Questions fréquentes</h1>
    <p class="text-green-200 mt-3 max-w-xl mx-auto">
        Tout ce que vous devez savoir sur nos animaux, nos visites et nos services.
    </p>
</div>

<div class="max-w-4xl mx-auto px-8 py-16">

    <?php if($faqs->isEmpty()): ?>
    <p class="text-center text-gray-400">Aucune FAQ disponible pour le moment.</p>
    <?php else: ?>

    <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categorie => $questions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="mb-12">
        <h2 class="text-xl font-bold text-green-800 mb-6 flex items-center gap-2">
            <span class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center text-sm">
                <?php switch($categorie):
                    case ('Achat'): ?> 🛒 <?php break; ?>
                    <?php case ('Visites'): ?> 🗓️ <?php break; ?>
                    <?php default: ?> ❓
                <?php endswitch; ?>
            </span>
            <?php echo e($categorie); ?>

        </h2>

        <div class="space-y-3">
            <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden"
                 x-data="{ ouvert: false }">
                <button
                    class="w-full text-left px-6 py-4 flex justify-between items-center
                           hover:bg-gray-50 transition"
                    x-on:click="ouvert = !ouvert">
                    <span class="font-medium text-gray-800 pr-4"><?php echo e($faq->question); ?></span>
                    <span class="text-green-600 text-xl shrink-0 transition-transform"
                          x-bind:class="ouvert ? 'rotate-45' : ''">+</span>
                </button>
                <div x-show="ouvert"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-5">
                    <p class="text-gray-600 leading-relaxed"><?php echo e($faq->reponse); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php endif; ?>

    
    <div class="mt-12 bg-green-50 rounded-2xl p-8 text-center">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">
            Vous n'avez pas trouvé votre réponse ?
        </h3>
        <p class="text-gray-500 text-sm mb-5">
            Notre équipe vous répond dans les 48 heures.
        </p>
        <a href="<?php echo e(route('vitrine.contact')); ?>"
           class="bg-green-800 text-white px-8 py-3 rounded-full font-semibold
                  hover:bg-green-900 transition">
            Nous contacter
        </a>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/faq.blade.php ENDPATH**/ ?>