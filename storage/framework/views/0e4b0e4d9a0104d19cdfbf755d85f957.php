<?php $__env->startSection('title', 'Enregistrer une vente'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.ventes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Nouvelle vente</h1>
</div>

<form method="POST" action="<?php echo e(route('admin.ventes.store')); ?>"
      class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <?php echo csrf_field(); ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date *</label>
            <input type="date" name="date" id="date" value="<?php echo e(old('date', date('Y-m-d'))); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type de vente *</label>
            <select name="type_vente" id="type_vente" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="animal" <?php echo e(old('type_vente') == 'animal' ? 'selected' : ''); ?>>Animal</option>
                <option value="produit" <?php echo e(old('type_vente') == 'produit' ? 'selected' : ''); ?>>Produit</option>
            </select>
        </div>

        <div id="champ-animal">
            <label class="block text-sm font-medium text-gray-700 mb-1">Animal</label>
            <select name="animal_id" id="animal_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                <?php $__currentLoopData = $animaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $animal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($animal->id); ?>" <?php echo e(old('animal_id') == $animal->id ? 'selected' : ''); ?>>
                        <?php echo e($animal->nom ?: ($animal->espece->nom ?? 'Animal #' . $animal->id)); ?>

                        <?php if($animal->race): ?> (<?php echo e($animal->race->nom); ?>) <?php endif; ?>
                        — <?php echo e(number_format((float)$animal->prix, 0, ',', ' ')); ?> FCFA
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div id="champ-produit" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-1">Produit</label>
            <select name="produit_id" id="produit_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner...</option>
                <?php $__currentLoopData = $produits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $produit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($produit->id); ?>" <?php echo e(old('produit_id') == $produit->id ? 'selected' : ''); ?>>
                        <?php echo e($produit->nom); ?> (<?php echo e($produit->quantite_stock); ?> <?php echo e($produit->unite); ?> dispo)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Client</label>
            <select name="client_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Client anonyme</option>
                <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($client->id); ?>" <?php echo e(old('client_id') == $client->id ? 'selected' : ''); ?>>
                        <?php echo e($client->nom); ?> <?php echo e($client->prenom); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantité *</label>
            <input type="number" name="quantite" id="quantite" value="<?php echo e(old('quantite', 1)); ?>"
                   step="0.01" min="0.01" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"
                   oninput="recalculer()">
            <p id="note-quantite" class="text-xs text-amber-600 mt-1 hidden">
                ⚠ Un animal est une pièce unique — la quantité est fixée à 1.
            </p>
        </div>

        
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Prix unitaire (FCFA)
                <span class="ml-1 text-xs font-normal text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full">
                    Défini sur la fiche de l'animal/produit — non modifiable ici
                </span>
            </label>
            <input type="text" id="prix_affiche" readonly
                   placeholder="Sélectionner un article ci-dessus..."
                   class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-600 cursor-not-allowed">
            
            <input type="hidden" name="prix" id="prix" value="0">
        </div>

        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Acompte versé (FCFA)
                <span class="text-xs text-gray-500 font-normal">(optionnel)</span>
            </label>
            <input type="number" name="acompte" id="acompte" value="<?php echo e(old('acompte', 0)); ?>"
                   step="1" min="0"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"
                   oninput="recalculer()">
        </div>

        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Reliquat / Reste à payer (FCFA)
                <span class="text-xs text-green-700 bg-green-50 px-2 py-0.5 rounded-full">Calculé auto</span>
            </label>
            <input type="text" id="reliquat_affiche" readonly
                   class="w-full border rounded-lg px-3 py-2 text-sm bg-gray-50 text-gray-700 font-semibold cursor-not-allowed">
            <input type="hidden" name="reliquat" id="reliquat" value="0">
        </div>

    </div>

    
    <div class="mt-5 bg-gray-50 rounded-xl border border-gray-200 p-4 text-sm" id="recap">
        <div class="flex justify-between py-1 border-b border-gray-200">
            <span class="text-gray-600">Total</span>
            <span class="font-medium text-gray-900" id="recap-total">—</span>
        </div>
        <div class="flex justify-between py-1 border-b border-gray-200">
            <span class="text-gray-600">Acompte versé</span>
            <span class="text-gray-700" id="recap-acompte">0 FCFA</span>
        </div>
        <div class="flex justify-between py-2 font-semibold text-base">
            <span class="text-green-800">Reliquat (Solde à payer)</span>
            <span class="text-green-800" id="recap-reliquat">—</span>
        </div>
    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer la vente
        </button>
        <a href="<?php echo e(route('admin.ventes.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">Annuler</a>
    </div>
</form>

<script>
// Catalogue des prix transmis depuis le contrôleur
const prixAnimaux  = <?php echo $prixAnimaux; ?>;
const prixProduits = <?php echo $prixProduits; ?>;

function formatFCFA(n) {
    return Number(n).toLocaleString('fr-FR') + ' FCFA';
}

function getPrixCatalogue() {
    const type = document.getElementById('type_vente').value;
    if (type === 'animal') {
        const id = document.getElementById('animal_id').value;
        return id && prixAnimaux[id] !== undefined ? prixAnimaux[id] : 0;
    } else {
        const id = document.getElementById('produit_id').value;
        return id && prixProduits[id] !== undefined ? prixProduits[id] : 0;
    }
}

function recalculer() {
    const prix     = getPrixCatalogue();
    const quantite = parseFloat(document.getElementById('quantite').value) || 0;
    const acompte  = parseFloat(document.getElementById('acompte').value)  || 0;
    const total    = prix * quantite;
    const reliquat = Math.max(0, total - acompte);

    document.getElementById('prix_affiche').value     = prix > 0 ? formatFCFA(prix) : '';
    document.getElementById('prix').value             = prix;
    document.getElementById('reliquat_affiche').value = formatFCFA(reliquat);
    document.getElementById('reliquat').value         = reliquat;

    document.getElementById('recap-total').textContent    = formatFCFA(total);
    document.getElementById('recap-acompte').textContent  = formatFCFA(acompte);
    document.getElementById('recap-reliquat').textContent = formatFCFA(reliquat);
}

// Basculer les champs animal/produit et mettre à jour le prix
document.getElementById('type_vente').addEventListener('change', function () {
    const isAnimal = this.value === 'animal';
    document.getElementById('champ-animal').classList.toggle('hidden', !isAnimal);
    document.getElementById('champ-produit').classList.toggle('hidden', isAnimal);

    // Un animal = pièce unique : quantité forcée à 1 et verrouillée
    const quantiteInput = document.getElementById('quantite');
    const noteQuantite  = document.getElementById('note-quantite');
    if (isAnimal) {
        quantiteInput.value    = 1;
        quantiteInput.readOnly = true;
        quantiteInput.classList.add('bg-gray-50', 'cursor-not-allowed');
        noteQuantite.classList.remove('hidden');
    } else {
        quantiteInput.readOnly = false;
        quantiteInput.classList.remove('bg-gray-50', 'cursor-not-allowed');
        noteQuantite.classList.add('hidden');
    }
    recalculer();
});

document.getElementById('animal_id').addEventListener('change', recalculer);
document.getElementById('produit_id').addEventListener('change', recalculer);

// Initialisation au chargement : appliquer le verrouillage selon le type sélectionné
(function init() {
    const type = document.getElementById('type_vente').value;
    const quantiteInput = document.getElementById('quantite');
    const noteQuantite  = document.getElementById('note-quantite');
    if (type === 'animal') {
        quantiteInput.value    = 1;
        quantiteInput.readOnly = true;
        quantiteInput.classList.add('bg-gray-50', 'cursor-not-allowed');
        noteQuantite.classList.remove('hidden');
    }
    recalculer();
})();
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\admin\ventes\create.blade.php ENDPATH**/ ?>