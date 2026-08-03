
<?php $__env->startSection('title', 'Nos animaux — Ferme Parc BDD'); ?>

<?php $__env->startSection('content'); ?>

<style>
.page-hero { background: #14532d; padding: 140px 24px 60px; text-align: center; color: #fff; }
.page-hero .badge-label { background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.9); }
.page-hero h1 { font-family: var(--font-t); font-size: clamp(2.5rem, 5vw, 4rem); margin: 12px 0 10px; }
.page-hero p { color: rgba(255,255,255,0.7); }
.catalogue { background: #f9fafb; padding: 56px 0 96px; }
.filtres { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px; }
.filtre { padding: 9px 20px; border-radius: 50px; border: 2px solid #e5e7eb; background: #fff; color: #6b7280; font-size: 0.84rem; font-weight: 500; cursor: pointer; transition: all 0.3s ease; }
.filtre:hover, .filtre.active { background: #16a34a; border-color: #16a34a; color: #fff; }
.animaux-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 20px; margin-bottom: 48px; }
.animal-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.08); transition: all 0.3s ease; }
.animal-card:hover { transform: translateY(-5px); box-shadow: 0 16px 40px rgba(0,0,0,0.14); }
.animal-card.hidden { display: none; }
.card-img { position: relative; height: 210px; overflow: hidden; background: linear-gradient(135deg, #dcfce7, #f0fdf4); }
.card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.animal-card:hover .card-img img { transform: scale(1.07); }
.card-img .no-img { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; color: #9ca3af; }
.cat-tag { position: absolute; top: 10px; left: 10px; font-size: 0.68rem; font-weight: 700; padding: 4px 10px; border-radius: 50px; text-transform: uppercase; letter-spacing: 0.5px; }
.card-body { padding: 18px; }
.card-body h3 { font-size: 1rem; font-weight: 700; color: #1f2937; margin-bottom: 4px; }
.card-body .latin { font-style: italic; color: #6b7280; font-size: 0.82rem; margin-bottom: 12px; }
.btn-contact { display: inline-block; padding: 8px 18px; background: #f0fdf4; color: #166534; border-radius: 50px; font-size: 0.8rem; font-weight: 600; transition: all 0.3s ease; }
.btn-contact:hover { background: #16a34a; color: #fff; }
.contact-cta { text-align: center; background: #fff; border-radius: 16px; padding: 40px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
.contact-cta h3 { font-family: var(--font-t); font-size: 1.5rem; margin-bottom: 10px; }
.contact-cta p { color: #6b7280; margin-bottom: 20px; }

/* Tags couleurs par catégorie */
.tag-bovins    { background: #fef3c7; color: #92400e; }
.tag-caprins   { background: #d1fae5; color: #065f46; }
.tag-oiseaux   { background: #e0e7ff; color: #3730a3; }
.tag-grands    { background: #fce7f3; color: #9d174d; }
.tag-reptiles  { background: #f0fdf4; color: #166534; }
.tag-default   { background: #f3f4f6; color: #374151; }

@media (max-width: 480px) {
    .animaux-grid { grid-template-columns: 1fr; }
}
</style>

<!-- HERO PAGE -->
<div class="page-hero">
    <span class="badge-label">Notre collection</span>
    <h1>Nos animaux</h1>
    <p><?php echo e($animaux->total()); ?> animaux exceptionnels vous attendent à Bayakh</p>
</div>

<!-- CATALOGUE -->
<section class="catalogue">
    <div class="container">

        <!-- Filtres catégories -->
        <div class="filtres">
            <button class="filtre active" data-cat="tous">Tous</button>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button class="filtre" data-cat="<?php echo e($cat->id); ?>">
                    <?php echo e($cat->nom); ?> (<?php echo e($cat->animaux_count ?? 0); ?>)
                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Grille -->
        <div class="animaux-grid" id="animaux-grid">
            <?php $__empty_1 = true; $__currentLoopData = $animaux; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $animal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $photo = $animal->medias
                    ->where('type','photo')
                    ->where('est_principale', true)
                    ->first()
                    ?? $animal->medias->where('type','photo')->first();

                $tagClass = 'tag-' . strtolower(str_replace(' ','', $animal->categorie->nom ?? ''));
            ?>
            <div class="animal-card anim" data-cat="<?php echo e($animal->categorie_id); ?>">
                <div class="card-img">
                    <?php if($photo): ?>
                        <img src="<?php echo e($photo->getUrl()); ?>"
                             alt="<?php echo e($animal->nom ?? $animal->espece->nom); ?>">
                    <?php else: ?>
                        <div class="no-img">📷 Photo à venir</div>
                    <?php endif; ?>
                    <span class="cat-tag <?php echo e($tagClass); ?>">
                        <?php echo e($animal->categorie->nom ?? '—'); ?>

                    </span>
                </div>
                <div class="card-body">
                    <h3><?php echo e($animal->nom ?? $animal->espece->nom); ?></h3>
                    <p class="latin">
                        <?php echo e($animal->espece->nom ?? '—'); ?>

                        <?php if($animal->race): ?> · <?php echo e($animal->race->nom); ?> <?php endif; ?>
                    </p>
                    <a href="<?php echo e(route('vitrine.contact')); ?>" class="btn-contact">
                        Nous contacter
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="grid-column:1/-1;text-align:center;padding:60px;color:#9ca3af;">
                <p style="font-size:2rem;margin-bottom:12px;">🐾</p>
                <p>Aucun animal disponible pour le moment.</p>
            </div>
            <?php endif; ?>
        </div>

        <?php echo e($animaux->links()); ?>


        <div class="contact-cta" style="margin-top:48px;">
            <h3>Vous cherchez un animal en particulier ?</h3>
            <p>Contactez-nous, nous serons ravis de vous aider.</p>
            <a href="<?php echo e(route('vitrine.contact')); ?>" class="btn btn-primary">
                Nous contacter
            </a>
        </div>

    </div>
</section>

<?php $__env->startPush('scripts'); ?>
<script>
document.querySelectorAll('.filtre').forEach(btn => {
    btn.addEventListener('click', function () {
        document.querySelectorAll('.filtre').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.cat;
        document.querySelectorAll('.animal-card').forEach(card => {
            card.classList.toggle('hidden', !(cat === 'tous' || card.dataset.cat === cat));
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/animaux.blade.php ENDPATH**/ ?>