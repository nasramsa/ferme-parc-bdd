<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; padding: 30px; }
        .header { border-bottom: 3px solid #166534; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #166534; font-size: 20px; margin-bottom: 4px; }
        .header p { color: #6b7280; font-size: 10px; }
        .badge { background: #dcfce7; color: #166534; padding: 3px 10px; border-radius: 20px;
                 font-size: 9px; display: inline-block; }
        .badge-statut { margin-left: 10px; }
        h2 { color: #166534; font-size: 13px; margin: 20px 0 8px; border-left: 3px solid #166534;
             padding-left: 8px; }
        table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 6px 10px; }
        .info-table tr:nth-child(even) { background: #f9fafb; }
        .info-table td:first-child { color: #6b7280; width: 40%; }
        .info-table td:last-child { font-weight: 600; }
        .soins-table th { background: #166534; color: white; padding: 6px 8px; text-align: left; }
        .soins-table td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
        .soins-table tr:hover td { background: #f0fdf4; }
        .footer { margin-top: 40px; padding-top: 10px; border-top: 1px solid #e5e7eb;
                  font-size: 9px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>

    <div class="header">
        <h1>🐾 Ferme Parc BDD — Fiche Animal</h1>
        <p>Document confidentiel — Usage interne uniquement</p>
    </div>

    <div>
        <strong style="font-size:16px; color:#1f2937;">
            <?php echo e($animal->nom ?? $animal->espece->nom); ?>

        </strong>
        <span class="badge"><?php echo e($animal->espece->nom); ?></span>
        <span class="badge badge-statut"><?php echo e(ucfirst(str_replace('_',' ',$animal->statut))); ?></span>
    </div>

    <h2>Informations générales</h2>
    <table class="info-table">
        <tr><td>Catégorie</td><td><?php echo e($animal->espece->categorie->nom); ?></td></tr>
        <tr><td>Espèce</td><td><?php echo e($animal->espece->nom); ?></td></tr>
        <tr><td>Race</td><td><?php echo e($animal->race->nom ?? '—'); ?></td></tr>
        <tr><td>Sexe</td><td><?php echo e(ucfirst($animal->sexe)); ?></td></tr>
        <tr><td>Date d'entrée</td><td><?php echo e($animal->date_entree->format('d/m/Y')); ?></td></tr>
        <tr><td>Pays d'origine</td><td><?php echo e($animal->pays_origine ?? '—'); ?></td></tr>
        <tr><td>Statut</td><td><?php echo e(ucfirst(str_replace('_',' ',$animal->statut))); ?></td></tr>
        <tr><td>Visible sur vitrine</td><td><?php echo e($animal->disponible_vitrine ? 'Oui' : 'Non'); ?></td></tr>
    </table>

    <?php if($animal->soins->count() > 0): ?>
    <h2>Historique des soins (<?php echo e($animal->soins->count()); ?> interventions)</h2>
    <table class="soins-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type d'intervention</th>
                <th>Produit utilisé</th>
                <th>Observations</th>
                <th>Intervenant</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $animal->soins->sortByDesc('date'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($soin->date->format('d/m/Y')); ?></td>
                <td><?php echo e(ucfirst(str_replace('_',' ',$soin->type_intervention))); ?></td>
                <td><?php echo e($soin->produit_utilise ?? '—'); ?></td>
                <td><?php echo e(\Illuminate\Support\Str::limit($soin->observations, 50) ?? '—'); ?></td>
                <td><?php echo e($soin->user->name); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
    <?php else: ?>
    <h2>Soins</h2>
    <p style="color:#9ca3af; font-size:10px; margin-top:5px;">Aucun soin enregistré.</p>
    <?php endif; ?>

    <div class="footer">
        Document généré le <?php echo e(now()->format('d/m/Y à H:i')); ?> · Ferme Parc BDD · Bayakh, Sénégal
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/animaux/fiche-pdf.blade.php ENDPATH**/ ?>