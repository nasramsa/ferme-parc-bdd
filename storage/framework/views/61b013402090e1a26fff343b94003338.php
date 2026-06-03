
<?php $__env->startSection('title', 'Contact — Ferme Parc BDD'); ?>

<?php $__env->startSection('content'); ?>

<div class="bg-green-900 text-white py-12 px-8 text-center">
    <h1 class="text-4xl font-bold">Nous contacter</h1>
    <p class="text-green-200 mt-2">Pour toute demande d'achat, de visite ou de renseignement</p>
</div>

<div class="max-w-5xl mx-auto px-8 py-16">

    <?php if(session('success')): ?>
    <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-xl mb-8 text-sm">
        ✅ <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

        
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-8">Nos coordonnées</h2>

            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <span class="text-2xl">📍</span>
                    <div>
                        <p class="font-semibold text-gray-800">Adresse</p>
                        <p class="text-gray-600 text-sm mt-1">Bayakh, Thiès, Sénégal</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="text-2xl">📞</span>
                    <div>
                        <p class="font-semibold text-gray-800">Téléphone</p>
                        <p class="text-gray-600 text-sm mt-1">+221 XX XXX XX XX</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="text-2xl">⏰</span>
                    <div>
                        <p class="font-semibold text-gray-800">Horaires</p>
                        <p class="text-gray-600 text-sm mt-1">Lundi – Vendredi : 8h00 – 17h00</p>
                        <p class="text-gray-600 text-sm">Samedi : 8h00 – 13h00</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="text-2xl">🐾</span>
                    <div>
                        <p class="font-semibold text-gray-800">Visites</p>
                        <p class="text-gray-600 text-sm mt-1">
                            Les visites sont possibles sur rendez-vous.
                            Groupes scolaires, familles et professionnels bienvenus.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Envoyer un message</h2>

            <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p><?php echo e($e); ?></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('vitrine.contact.send')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                    <input type="text" name="nom" value="<?php echo e(old('nom')); ?>" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                    <select name="sujet"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                   focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="renseignement">Demande de renseignement</option>
                        <option value="achat">Achat d'animal</option>
                        <option value="visite">Demande de visite</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                    <textarea name="message" rows="5" required
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                     focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                                     resize-none"><?php echo e(old('message')); ?></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-green-800 text-white py-3 rounded-xl font-semibold
                               hover:bg-green-900 transition">
                    Envoyer le message
                </button>

                <p class="text-xs text-gray-400 text-center">
                    Nous vous répondrons dans les 48 heures ouvrables.
                </p>
            </form>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/contact.blade.php ENDPATH**/ ?>