<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Facture <?php echo e($vente->numeroFacture()); ?></title>
    <style>
        @page {
            margin: 25px 35px 30px 35px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
            background: #ffffff;
            line-height: 1.4;
        }

        .header-table {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }

        .logo-img {
            max-height: 60px;
            max-width: 160px;
            display: block;
        }

        .logo-text-box {
            display: inline-block;
            vertical-align: middle;
        }

        .logo-brand {
            font-size: 18px;
            font-weight: bold;
            color: #047857;
            letter-spacing: 0.5px;
        }

        .logo-sub {
            font-size: 10px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .facture-title {
            font-size: 28px;
            font-weight: 900;
            color: #111827;
            letter-spacing: 3px;
            text-transform: uppercase;
            line-height: 1;
        }

        .numero-facture {
            font-size: 11px;
            color: #4b5563;
            margin-top: 5px;
            font-weight: 600;
        }

        /* ── CLIENT & DATE SECTION ── */
        .client-date-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .client-col {
            width: 55%;
            vertical-align: top;
        }

        .date-col {
            width: 45%;
            text-align: right;
            vertical-align: top;
        }

        .client-name {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 3px;
        }

        .client-meta {
            font-size: 10.5px;
            color: #4b5563;
            line-height: 1.4;
        }

        .date-text {
            font-size: 11px;
            color: #374151;
            font-weight: 500;
        }

        .divider {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 15px 0 20px 0;
        }

        /* ── ARTICLES TABLE ── */
        .articles-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .articles-table thead th {
            background-color: #047857;
            color: #ffffff;
            padding: 8px 10px;
            font-size: 10.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .articles-table thead th.text-left { text-align: left; }
        .articles-table thead th.text-right { text-align: right; }
        .articles-table thead th.text-center { text-align: center; }

        .articles-table tbody td {
            padding: 8px 10px;
            font-size: 11px;
            border-bottom: 1px solid #f3f4f6;
            color: #1f2937;
        }

        .articles-table tbody tr:nth-child(even) td {
            background-color: #f9fafb;
        }

        /* ── TOTALS SECTION ── */
        .totals-container {
            width: 100%;
            margin-top: 10px;
        }

        .totals-table {
            width: 280px;
            float: right;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 4px 6px;
            font-size: 11px;
        }

        .totals-label {
            text-align: right;
            color: #4b5563;
            font-weight: 600;
            width: 60%;
        }

        .totals-val {
            text-align: right;
            color: #111827;
            font-weight: 600;
            width: 40%;
        }

        .solde-row td {
            font-size: 12px;
            font-weight: bold;
            color: #047857;
            padding-top: 8px;
            border-top: 2px solid #047857;
        }

        .devise-text {
            font-size: 10px;
            font-weight: 600;
            color: #6b7280;
            padding-top: 6px;
        }

        .clearfix {
            clear: both;
        }

        /* ── FOOTER ── */
        .footer-wrapper {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-left {
            width: 50%;
            text-align: left;
            vertical-align: middle;
            font-size: 10px;
            color: #4b5563;
            line-height: 1.5;
        }

        .footer-right {
            width: 50%;
            text-align: right;
            vertical-align: middle;
            font-size: 10px;
            color: #4b5563;
            line-height: 1.5;
        }

        .footer-label {
            font-weight: bold;
            color: #111827;
        }
    </style>
</head>
<body>

    
    <table class="header-table">
        <tr>
            <td style="width: 50%; vertical-align: middle;">
                <?php if(!empty($logoBase64)): ?>
                    <img src="<?php echo e($logoBase64); ?>" class="logo-img" alt="Logo Ferme BDD">
                <?php else: ?>
                    <div class="logo-text-box">
                        <div class="logo-brand">FERME BDD</div>
                        <div class="logo-sub">Ferme & Parc Écologique</div>
                    </div>
                <?php endif; ?>
            </td>
            <td style="width: 50%; text-align: right; vertical-align: middle;">
                <div class="facture-title">FACTURE</div>
                <div class="numero-facture">N° <?php echo e($vente->numeroFacture()); ?></div>
            </td>
        </tr>
    </table>

    
    <table class="client-date-table">
        <tr>
            <td class="client-col">
                <?php if($vente->client): ?>
                    <div class="client-name">
                        <?php echo e($vente->client->prenom ? ($vente->client->prenom . ' ' . $vente->client->nom) : $vente->client->nom); ?>

                    </div>
                    <div class="client-meta">
                        <?php if($vente->client->type): ?><span>Type : <?php echo e(ucfirst($vente->client->type)); ?></span><br><?php endif; ?>
                        <?php if($vente->client->contact): ?><span>Contact : <?php echo e($vente->client->contact); ?></span><br><?php endif; ?>
                        <?php if($vente->client->adresse): ?><span>Adresse : <?php echo e($vente->client->adresse); ?></span><br><?php endif; ?>
                        <?php if($vente->client->email): ?><span>Email : <?php echo e($vente->client->email); ?></span><?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="client-name">Client anonyme / Comptant</div>
                <?php endif; ?>
            </td>
            <td class="date-col">
                <div class="date-text">
                    Bayakh, le <?php echo e(\Carbon\Carbon::parse($vente->date)->translatedFormat('d F Y')); ?>

                </div>
            </td>
        </tr>
    </table>

    <hr class="divider">

    
    <table class="articles-table">
        <thead>
            <tr>
                <th class="text-left" style="width: 50%;">PRODUITS</th>
                <th class="text-right" style="width: 18%;">PRIX U</th>
                <th class="text-center" style="width: 12%;">QTE</th>
                <th class="text-right" style="width: 20%;">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php if($vente->lignes && $vente->lignes->count() > 0): ?>
                <?php $__currentLoopData = $vente->lignes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ligne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td style="text-align: left;">
                        <strong><?php echo e($ligne->designation); ?></strong>
                        <?php if($ligne->type_article === 'animal'): ?>
                            <span style="color: #047857; font-size: 10px; font-weight: bold;">[Animal]</span>
                        <?php else: ?>
                            <span style="color: #4b5563; font-size: 10px;">[Produit]</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;"><?php echo e(number_format($ligne->prix_unitaire, 0, ',', ' ')); ?> FCFA</td>
                    <td style="text-align: center;"><?php echo e(number_format($ligne->quantite, 0, ',', ' ')); ?></td>
                    <td style="text-align: right;"><strong><?php echo e(number_format($ligne->sous_total, 0, ',', ' ')); ?> FCFA</strong></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <tr>
                    <td style="text-align: left;">
                        <?php if($vente->type_vente === 'animal' && $vente->animal): ?>
                            <strong><?php echo e($vente->animal->nom ?? ($vente->animal->espece->nom ?? 'Animal')); ?></strong>
                            <?php if($vente->animal->numero_identification): ?>
                                <span style="color: #6b7280; font-size: 10px;">(Ref: <?php echo e($vente->animal->numero_identification); ?>)</span>
                            <?php endif; ?>
                        <?php elseif($vente->produit): ?>
                            <strong><?php echo e($vente->produit->nom); ?></strong>
                        <?php else: ?>
                            Article divers
                        <?php endif; ?>
                    </td>
                    <td style="text-align: right;"><?php echo e(number_format($vente->prix, 0, ',', ' ')); ?> FCFA</td>
                    <td style="text-align: center;"><?php echo e(number_format($vente->quantite, 0, ',', ' ')); ?></td>
                    <td style="text-align: right;"><strong><?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA</strong></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr class="divider">

    
    <div class="totals-container">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 40%; vertical-align: top;">
                    <div class="devise-text">DEVISE : XOF (Franc CFA)</div>
                    <div style="font-size: 9.5px; color: #6b7280; margin-top: 4px;">
                        Mode de paiement : Espèces / Chèque / Virement
                    </div>
                </td>
                <td style="width: 60%; vertical-align: top;">
                    <table class="totals-table">
                        <tr>
                            <td class="totals-label">TOTAL :</td>
                            <td class="totals-val"><?php echo e(number_format($vente->calculerTotal(), 0, ',', ' ')); ?> FCFA</td>
                        </tr>
                        <tr>
                            <td class="totals-label">ACOMPTE :</td>
                            <td class="totals-val"><?php echo e(number_format($vente->acompte ?? 0, 0, ',', ' ')); ?> FCFA</td>
                        </tr>
                        <tr>
                            <td class="totals-label">RELIQUAT :</td>
                            <td class="totals-val"><?php echo e(number_format($vente->reliquat ?? 0, 0, ',', ' ')); ?> FCFA</td>
                        </tr>
                        <tr class="solde-row">
                            <td class="totals-label" style="color: #047857;">TOTAL SOLDE À PAYER :</td>
                            <td class="totals-val" style="color: #047857;"><?php echo e(number_format($vente->calculerSoldeAPayer(), 0, ',', ' ')); ?> FCFA</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <div class="clearfix"></div>
    </div>

    
    <div class="footer-wrapper">
        <table class="footer-table">
            <tr>
                <td class="footer-left">
                    <span class="footer-label">Téléphone :</span> +221 77 913 67 95 / +221 77 655 81 36<br>
                    <span class="footer-label">Email :</span> contact@ferme-parc-bdd.sn
                </td>
                <td class="footer-right">
                    <span class="footer-label">Adresse :</span> Route de Kayar<br>
                    BAYAKH, THIÈS - SÉNÉGAL
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/ventes/facture-pdf.blade.php ENDPATH**/ ?>