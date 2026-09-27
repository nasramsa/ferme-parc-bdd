<?php $__env->startComponent('mail::message'); ?>
# ️ Alerte — Stock bas

Bonjour,

Le stock du produit **<?php echo e($produit->nom); ?>** est passé sous le seuil d'alerte.

| | |
|---|---|
| **Produit** | <?php echo e($produit->nom); ?> |
| **Stock actuel** | <?php echo e($produit->quantite_stock); ?> <?php echo e($produit->unite); ?> |
| **Seuil d'alerte** | <?php echo e($produit->seuil_alerte); ?> <?php echo e($produit->unite); ?> |

Un réapprovisionnement est recommandé dès que possible.

<?php $__env->startComponent('mail::button', ['url' => url('/admin/mouvements/create'), 'color' => 'red']); ?>
Enregistrer un réapprovisionnement
<?php echo $__env->renderComponent(); ?>

Cordialement,
**Système Ferme Parc BDD**
<?php echo $__env->renderComponent(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\emails\alerte-stock.blade.php ENDPATH**/ ?>