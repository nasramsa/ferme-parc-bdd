<?php $__env->startComponent('mail::message'); ?>
# Votre visite est confirmée ! 

Bonjour,

Nous avons le plaisir de confirmer votre visite à la **Ferme Parc BDD**.

**Détails confirmés :**

| | |
|---|---|
| **Groupe** | <?php echo e($visite->nom_groupe); ?> |
| **Date** | <?php echo e($visite->date->format('d/m/Y')); ?> |
| **Nombre de personnes** | <?php echo e($visite->nombre_personnes); ?> |

**Informations pratiques :**
- Adresse : Bayakh, Thiès, Sénégal
- Horaires d'accueil : 8h00 – 17h00
- Merci d'arriver 10 minutes avant l'heure prévue

Nous vous attendons avec impatience !

<?php $__env->startComponent('mail::button', ['url' => route('vitrine.contact'), 'color' => 'green']); ?>
Nous contacter si besoin
<?php echo $__env->renderComponent(); ?>

Cordialement,
**L'équipe Ferme Parc BDD**
<?php echo $__env->renderComponent(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views\emails\visite-confirmee.blade.php ENDPATH**/ ?>