<?php $__env->startSection('title', 'Enregistrer une vente'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <a href="<?php echo e(route('admin.ventes.index')); ?>" class="text-gray-500 text-sm hover:underline">← Retour à la liste</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Nouvelle vente / Facture</h1>
    <p class="text-gray-500 text-sm">Composez votre vente en sélectionnant un ou plusieurs animaux et produits.</p>
</div>

<form method="POST" action="<?php echo e(route('admin.ventes.store')); ?>" id="form-vente"
      class="bg-white rounded-xl shadow p-6 max-w-4xl">
    <?php echo csrf_field(); ?>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
        <ul class="list-disc list-inside">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pb-6 border-b border-gray-200 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Date de la transaction *</label>
            <input type="date" name="date" id="date" value="<?php echo e(old('date', date('Y-m-d'))); ?>" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Client acheteur</label>
            <select name="client_id"
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Client au comptant / Anonyme</option>
                <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($client->id); ?>" <?php echo e(old('client_id') == $client->id ? 'selected' : ''); ?>>
                        <?php echo e($client->nom); ?> <?php echo e($client->prenom); ?> <?php if($client->contact): ?>(<?php echo e($client->contact); ?>)<?php endif; ?>
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    
    <div class="mb-6">
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-base font-semibold text-gray-800">Articles vendus (Animaux et/ou Produits)</h2>
            <button type="button" onclick="ajouterLigne()"
                    class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                + Ajouter un article
            </button>
        </div>

        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 text-xs uppercase">
                    <tr>
                        <th class="py-2.5 px-3 w-32">Type</th>
                        <th class="py-2.5 px-3">Article (Animal / Produit)</th>
                        <th class="py-2.5 px-3 w-32 text-right">Prix U. (FCFA)</th>
                        <th class="py-2.5 px-3 w-24 text-center">Quantité</th>
                        <th class="py-2.5 px-3 w-36 text-right">Sous-total (FCFA)</th>
                        <th class="py-2.5 px-3 w-12 text-center"></th>
                    </tr>
                </thead>
                <tbody id="lignes-body" class="divide-y divide-gray-100">
                    
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-gray-200">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Acompte versé par le client (FCFA)
            </label>
            <input type="number" name="acompte" id="acompte" value="<?php echo e(old('acompte', 0)); ?>"
                   step="1" min="0"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500"
                   oninput="recalculerTotaux()">
            <p class="text-xs text-gray-400 mt-1">Laissez 0 si le client règle ultérieurement, ou saisissez le montant total pour un paiement intégral.</p>
        </div>

        <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 text-sm">
            <div class="flex justify-between py-1 border-b border-gray-200">
                <span class="text-gray-600">Total TTC de la facture :</span>
                <span class="font-bold text-gray-900" id="recap-total">0 FCFA</span>
            </div>
            <div class="flex justify-between py-1 border-b border-gray-200">
                <span class="text-gray-600">Acompte perçu :</span>
                <span class="text-gray-700 font-medium" id="recap-acompte">0 FCFA</span>
            </div>
            <div class="flex justify-between py-2 font-bold text-base">
                <span class="text-green-800">Solde restant dû (Reliquat) :</span>
                <span class="text-green-800" id="recap-reliquat">0 FCFA</span>
            </div>
        </div>
    </div>

    <div class="mt-8 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white font-medium px-6 py-2.5 rounded-lg hover:bg-green-800 text-sm shadow transition">
            Valider et générer la facture
        </button>
        <a href="<?php echo e(route('admin.ventes.index')); ?>"
           class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-lg text-sm hover:bg-gray-200 transition">Annuler</a>
    </div>
</form>

<script>
// Catalogues passés depuis le contrôleur
const catalogueAnimaux  = <?php echo json_encode($catalogueAnimaux); ?>;
const catalogueProduits = <?php echo json_encode($catalogueProduits); ?>;

let ligneIndex = 0;

function formatFCFA(n) {
    return Number(n).toLocaleString('fr-FR') + ' FCFA';
}

function ajouterLigne(typeDefault = 'animal', articleIdDefault = '', qteDefault = 1) {
    const tbody = document.getElementById('lignes-body');
    const tr = document.createElement('tr');
    tr.id = `ligne-${ligneIndex}`;
    tr.className = "hover:bg-gray-50";

    tr.innerHTML = `
        <td class="py-2 px-3 align-top">
            <select name="lignes[${ligneIndex}][type]" onchange="onTypeChange(${ligneIndex})" id="type-${ligneIndex}"
                    class="w-full border rounded-md px-2 py-1.5 text-xs bg-white focus:ring-1 focus:ring-green-500">
                <option value="animal" ${typeDefault === 'animal' ? 'selected' : ''}>Animal</option>
                <option value="produit" ${typeDefault === 'produit' ? 'selected' : ''}>Produit</option>
            </select>
        </td>
        <td class="py-2 px-3 align-top">
            <select name="lignes[${ligneIndex}][article_id]" onchange="onArticleChange(${ligneIndex})" id="article-${ligneIndex}" required
                    class="w-full border rounded-md px-2 py-1.5 text-xs bg-white focus:ring-1 focus:ring-green-500">
                <option value="">Sélectionner un article...</option>
            </select>
        </td>
        <td class="py-2 px-3 align-top text-right font-medium text-gray-700 text-xs pt-3" id="prix-view-${ligneIndex}">
            —
        </td>
        <td class="py-2 px-3 align-top">
            <input type="number" name="lignes[${ligneIndex}][quantite]" id="qte-${ligneIndex}" value="${qteDefault}"
                   min="0.01" step="0.01" required oninput="recalculerLigne(${ligneIndex})"
                   class="w-full border rounded-md px-2 py-1 text-xs text-center focus:ring-1 focus:ring-green-500">
        </td>
        <td class="py-2 px-3 align-top text-right font-bold text-gray-900 text-xs pt-3" id="sous-total-${ligneIndex}">
            0 FCFA
        </td>
        <td class="py-2 px-3 align-top text-center">
            <button type="button" onclick="supprimerLigne(${ligneIndex})" title="Supprimer cet article"
                    class="text-red-400 hover:text-red-700 text-base font-bold px-1.5 py-0.5 rounded hover:bg-red-50">
                &times;
            </button>
        </td>
    `;

    tbody.appendChild(tr);
    remplirOptionsArticles(ligneIndex, typeDefault, articleIdDefault);
    ligneIndex++;
    recalculerTotaux();
}

function onTypeChange(idx) {
    const type = document.getElementById(`type-${idx}`).value;
    remplirOptionsArticles(idx, type, '');
    const qteInput = document.getElementById(`qte-${idx}`);
    if (type === 'animal') {
        qteInput.value = 1;
        qteInput.readOnly = true;
        qteInput.classList.add('bg-gray-100', 'cursor-not-allowed');
    } else {
        qteInput.readOnly = false;
        qteInput.classList.remove('bg-gray-100', 'cursor-not-allowed');
    }
    recalculerLigne(idx);
}

function remplirOptionsArticles(idx, type, selectedId) {
    const select = document.getElementById(`article-${idx}`);
    select.innerHTML = '<option value="">Sélectionner...</option>';
    const items = type === 'animal' ? catalogueAnimaux : catalogueProduits;

    items.forEach(item => {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.textContent = `${item.nom} — ${formatFCFA(item.prix)}`;
        opt.dataset.prix = item.prix;
        if (String(item.id) === String(selectedId)) opt.selected = true;
        select.appendChild(opt);
    });

    onArticleChange(idx);
}

function onArticleChange(idx) {
    const select = document.getElementById(`article-${idx}`);
    const selectedOpt = select.options[select.selectedIndex];
    const prix = selectedOpt && selectedOpt.dataset.prix ? parseFloat(selectedOpt.dataset.prix) : 0;
    
    document.getElementById(`prix-view-${idx}`).textContent = prix > 0 ? formatFCFA(prix) : '—';
    recalculerLigne(idx);
}

function recalculerLigne(idx) {
    const select = document.getElementById(`article-${idx}`);
    const selectedOpt = select ? select.options[select.selectedIndex] : null;
    const prix = selectedOpt && selectedOpt.dataset.prix ? parseFloat(selectedOpt.dataset.prix) : 0;
    const qte = parseFloat(document.getElementById(`qte-${idx}`).value) || 0;
    const sousTotal = prix * qte;

    document.getElementById(`sous-total-${idx}`).textContent = formatFCFA(sousTotal);
    document.getElementById(`sous-total-${idx}`).dataset.val = sousTotal;

    recalculerTotaux();
}

function supprimerLigne(idx) {
    const tr = document.getElementById(`ligne-${idx}`);
    if (tr) {
        tr.remove();
        recalculerTotaux();
    }
}

function recalculerTotaux() {
    let total = 0;
    document.querySelectorAll('[id^="sous-total-"]').forEach(el => {
        total += parseFloat(el.dataset.val) || 0;
    });

    const acompte = parseFloat(document.getElementById('acompte').value) || 0;
    const reliquat = Math.max(0, total - acompte);

    document.getElementById('recap-total').textContent = formatFCFA(total);
    document.getElementById('recap-acompte').textContent = formatFCFA(acompte);
    document.getElementById('recap-reliquat').textContent = formatFCFA(reliquat);
}

// Initialiser avec une première ligne par défaut
document.addEventListener('DOMContentLoaded', () => {
    ajouterLigne('animal');
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/ventes/create.blade.php ENDPATH**/ ?>