<?php $__env->startComponent('mail::message'); ?>
# Demande de visite reçue 

Bonjour,

Nous avons bien reçu votre demande de visite à la **Ferme Parc BDD**.

**Récapitulatif de votre demande :**

| | |
|---|---|
| **Groupe** | <?php echo e($visite->nom_groupe); ?> |
| **Date souhaitée** | <?php echo e($visite->date->format('d/m/Y')); ?> |
| **Nombre de personnes** | <?php echo e($visite->nombre_personnes); ?> |
| **Type** | <?php echo e(ucfirst($visite->type_visiteur)); ?> |

Notre équipe examinera votre demande et vous contactera sous **48 heures** pour confirmer la date.

<?php $__env->startComponent('mail::button', ['url' => route('vitrine.contact'), 'color' => 'green']); ?>
Nous contacter
<?php echo $__env->renderComponent(); ?>

Cordialement,
**L'équipe Ferme Parc BDD**
Bayakh, Sénégal
<?php echo $__env->renderComponent(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\emails\visite-enregistree.blade.php ENDPATH**/ ?>