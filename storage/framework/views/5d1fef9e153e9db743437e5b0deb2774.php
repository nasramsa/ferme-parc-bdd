<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; padding: 25px; }
        .header { border-bottom: 3px solid #166534; padding-bottom: 12px; margin-bottom: 20px;
                  display: flex; justify-content: space-between; align-items: flex-end; }
        h1 { color: #166534; font-size: 18px; }
        p  { color: #6b7280; font-size: 10px; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #166534; color: white; padding: 7px 10px; text-align: left; }
        td { padding: 6px 10px; border-bottom: 1px solid #e5e7eb; }
        tr:nth-child(even) td { background: #f9fafb; }
        .total { margin-top: 15px; font-weight: bold; color: #166534; }
        .footer { margin-top: 30px; font-size: 9px; color: #9ca3af; text-align: center; border-top: 1px solid #e5e7eb; padding-top: 8px; }
    </style>
</head>
<body>

    <div class="header">
        <div>
            <h1>🗓️ Planning des visites</h1>
            <p>Ferme Parc BDD · Visites confirmées à venir</p>
        </div>
        <p>Généré le <?php echo e(now()->format('d/m/Y')); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Groupe</th>
                <th>Type</th>
                <th>Personnes</th>
                <th>Email contact</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $visites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><strong><?php echo e($visite->date->format('d/m/Y')); ?></strong></td>
                <td><?php echo e($visite->nom_groupe); ?></td>
                <td><?php echo e(ucfirst($visite->type_visiteur)); ?></td>
                <td><?php echo e($visite->nombre_personnes); ?></td>
                <td><?php echo e($visite->email_contact ?? '—'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <p class="total">Total : <?php echo e($visites->count()); ?> visite(s) confirmée(s)</p>

    <div class="footer">
        Ferme Parc BDD · Bayakh, Sénégal · Document à usage interne
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/visites/planning-pdf.blade.php ENDPATH**/ ?>