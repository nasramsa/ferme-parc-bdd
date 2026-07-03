
<?php $__env->startSection('title', 'Ferme Parc BDD — Une fierté africaine'); ?>

<?php $__env->startSection('content'); ?>

<style>
.hero { position: relative; min-height: 100vh; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.hero-bg { position: absolute; inset: 0; background: linear-gradient(135deg, #14532d 0%, #1a4731 60%, #0d3320 100%); }
.hero-bg img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.35; }
.hero-overlay { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(20,83,45,0.6) 0%, rgba(20,83,45,0.4) 50%, rgba(20,83,45,0.75) 100%); }
.hero-content { position: relative; z-index: 2; text-align: center; color: #fff; padding: 120px 24px 80px; max-width: 820px; animation: fadeUp 1s ease; }
.hero-badge { display: inline-block; background: rgba(255,255,255,0.12); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); color: rgba(255,255,255,0.9); font-size: 0.78rem; font-weight: 500; letter-spacing: 2px; text-transform: uppercase; padding: 8px 20px; border-radius: 50px; margin-bottom: 24px; }
.hero-title { font-family: var(--font-t); font-size: clamp(3rem, 9vw, 6.5rem); font-weight: 700; line-height: 1.1; margin-bottom: 14px; text-shadow: 0 2px 20px rgba(0,0,0,0.3); }
.hero-title .accent { color: #4ade80; }
.hero-subtitle { font-family: var(--font-t); font-size: clamp(1.1rem, 2.5vw, 1.4rem); font-style: italic; color: rgba(255,255,255,0.8); margin-bottom: 20px; }
.hero-desc { font-size: 1rem; color: rgba(255,255,255,0.7); max-width: 560px; margin: 0 auto 40px; line-height: 1.8; }
.hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; margin-bottom: 56px; }
.hero-stats { display: inline-flex; align-items: center; gap: 28px; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 20px 36px; }
.stat { text-align: center; }
.stat-num { display: block; font-family: var(--font-t); font-size: 2rem; font-weight: 700; color: #4ade80; }
.stat-label { font-size: 0.75rem; color: rgba(255,255,255,0.65); text-transform: uppercase; letter-spacing: 1px; }
.stat-sep { width: 1px; height: 44px; background: rgba(255,255,255,0.2); }
.hero-scroll { position: absolute; bottom: 28px; left: 50%; transform: translateX(-50%); z-index: 2; color: rgba(255,255,255,0.55); font-size: 0.7rem; letter-spacing: 1px; text-transform: uppercase; display: flex; flex-direction: column; align-items: center; gap: 6px; animation: bounce 2s infinite; }
.scroll-icon { width: 34px; height: 34px; border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; }

/* APERCU ANIMAUX */
.apercu-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
.apercu-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.08); transition: all 0.3s ease; }
.apercu-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.14); }
.apercu-card img { width: 100%; height: 220px; object-fit: cover; transition: transform 0.5s ease; }
.apercu-card:hover img { transform: scale(1.06); }
.apercu-info { padding: 16px; display: flex; justify-content: space-between; align-items: center; }
.apercu-info h3 { font-size: 1rem; font-weight: 600; }
.cat-pill { font-size: 0.7rem; font-weight: 600; padding: 4px 10px; border-radius: 50px; background: var(--vert-clair); color: var(--vert-dark); }
.voir-tout { text-align: center; margin-top: 8px; }

/* VISITES */
.visites-section { background: var(--vert-dark); }
.visites-section .section-title { color: #fff; }
.visites-section .section-desc { color: rgba(255,255,255,0.7); }
.visites-section .badge-label { background: rgba(255,255,255,0.15); color: rgba(255,255,255,0.9); }
.visites-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
.visite-card { background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12); border-radius: 16px; padding: 32px 24px; transition: all 0.3s ease; position: relative; }
.visite-card:hover { background: rgba(255,255,255,0.12); transform: translateY(-4px); }
.visite-card.featured { background: rgba(255,255,255,0.14); border-color: rgba(255,255,255,0.25); }
.featured-pill { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #4ade80; color: #14532d; font-size: 0.72rem; font-weight: 700; padding: 4px 14px; border-radius: 50px; }
.visite-card h3 { font-family: var(--font-t); font-size: 1.3rem; color: #fff; margin: 12px 0 10px; }
.visite-card p { color: rgba(255,255,255,0.65); font-size: 0.88rem; line-height: 1.7; margin-bottom: 16px; }
.visite-icon { font-size: 2.2rem; }
.visite-card ul { margin-bottom: 20px; }
.visite-card ul li { color: rgba(255,255,255,0.75); font-size: 0.84rem; padding: 5px 0; border-bottom: 1px solid rgba(255,255,255,0.07); }
.visite-card ul li:last-child { border: none; }
.visite-tarif { color: #4ade80; font-family: var(--font-t); font-size: 1.1rem; font-weight: 600; margin-bottom: 16px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.1); }
.btn-outline-white { display: inline-block; padding: 12px 24px; border: 2px solid rgba(255,255,255,0.5); color: #fff; border-radius: 50px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; text-align: center; }
.btn-outline-white:hover { background: rgba(255,255,255,0.15); border-color: #fff; }
.btn-white { display: inline-block; padding: 12px 24px; background: #fff; color: #14532d; border-radius: 50px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; text-align: center; }
.btn-white:hover { background: #f0fdf4; transform: translateY(-2px); }
.btn-full { width: 100%; }
.horaires-bar { display: flex; align-items: center; justify-content: center; gap: 36px; background: rgba(255,255,255,0.08); border-radius: 16px; padding: 28px 40px; flex-wrap: wrap; }
.horaire { display: flex; align-items: center; gap: 14px; }
.horaire span { font-size: 1.4rem; }
.horaire strong { display: block; color: #fff; font-size: 0.9rem; }
.horaire p { color: rgba(255,255,255,0.6); font-size: 0.85rem; margin: 0; }
.h-sep { width: 1px; height: 44px; background: rgba(255,255,255,0.15); }

/* CTA CONTACT */
.cta-contact { background: var(--vert-dark); text-align: center; color: #fff; }
.cta-contact h2 { font-family: var(--font-t); font-size: 2rem; margin-bottom: 12px; }
.cta-contact p { color: rgba(255,255,255,0.7); margin-bottom: 28px; }

@media (max-width: 768px) {
    .apercu-grid { grid-template-columns: 1fr 1fr; }
    .visites-grid { grid-template-columns: 1fr; }
    .horaires-bar { flex-direction: column; gap: 16px; }
    .h-sep { display: none; }
    .hero-stats { padding: 16px 24px; gap: 20px; }
    .stat-sep { display: none; }
}
@media (max-width: 480px) {
    .apercu-grid { grid-template-columns: 1fr; }
    .hero-btns { flex-direction: column; align-items: center; }
}
</style>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg">
        
        <img src="<?php echo e(asset('images/hero.jpg')); ?>" alt="Ferme Parc BDD">
        <div class="hero-overlay"></div>
    </div>
    <div class="hero-content">
        <span class="hero-badge">✦ Bayakh · Thiès · Sénégal ✦</span>
        <h1 class="hero-title">
            Ferme Parc <span class="accent">BDD</span>
        </h1>
        <p class="hero-subtitle">Une fierté africaine à visiter au Sénégal</p>
        <p class="hero-desc">
            Un écrin de nature exceptionnel abritant plus de
            <?php echo e(\App\Models\Animal::count()); ?> animaux exceptionnels —
            bovins rares, oiseaux tropicaux, grands animaux d'Afrique et bien plus encore.
        </p>
        <div class="hero-btns">
            <a href="<?php echo e(route('vitrine.animaux')); ?>" class="btn btn-primary">
                Découvrir nos animaux
            </a>
            <a href="#visites" class="btn btn-outline">Planifier une visite</a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <span class="stat-num"><?php echo e(\App\Models\Animal::count()); ?></span>
                <span class="stat-label">Animaux</span>
            </div>
            <div class="stat-sep"></div>
            <div class="stat">
                <span class="stat-num"><?php echo e(\App\Models\Espece::count()); ?></span>
                <span class="stat-label">Espèces</span>
            </div>
            <div class="stat-sep"></div>
            <div class="stat">
                <span class="stat-num"><?php echo e(\App\Models\Categorie::count()); ?></span>
                <span class="stat-label">Catégories</span>
            </div>
        </div>
    </div>
    <a href="#apercu" class="hero-scroll">
        <span>Découvrir</span>
        <div class="scroll-icon">↓</div>
    </a>
</section>

<!-- APERÇU ANIMAUX -->
<section class="section" id="apercu" style="background: #f9fafb;">
    <div class="container">
        <div class="section-header">
            <span class="badge-label">Notre collection</span>
            <h2 class="section-title">Quelques-uns de nos animaux</h2>
            <p class="section-desc">Des espèces uniques soigneusement sélectionnées</p>
        </div>
        <div class="apercu-grid">
            <?php $__currentLoopData = $animauxEnVedette; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $animal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $photo = $animal->medias
                    ->where('type','photo')
                    ->where('est_principale', true)
                    ->first()
                    ?? $animal->medias->where('type','photo')->first();
            ?>
            <a href="<?php echo e(route('vitrine.animal', $animal->id)); ?>" class="apercu-card anim">
                <?php if($photo): ?>
                    <img src="<?php echo e($photo->getUrl()); ?>"
                         alt="<?php echo e($animal->nom ?? $animal->espece->nom); ?>">
                <?php else: ?>
                    <div style="height:220px;background:linear-gradient(135deg,#dcfce7,#f0fdf4);display:flex;align-items:center;justify-content:center;">
                        <span style="font-size:3rem;opacity:0.3;">📷</span>
                    </div>
                <?php endif; ?>
                <div class="apercu-info">
                    <h3><?php echo e($animal->nom ?? $animal->espece->nom); ?></h3>
                    <span class="cat-pill"><?php echo e($animal->categorie->nom); ?></span>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="voir-tout">
            <a href="<?php echo e(route('vitrine.animaux')); ?>" class="btn btn-primary">
                Voir tous nos animaux →
            </a>
        </div>
    </div>
</section>

<!-- VISITES -->
<section class="section visites-section" id="visites">
    <div class="container">
        <div class="section-header">
            <span class="badge-label">Venez nous voir</span>
            <h2 class="section-title">Visites & Tarifs</h2>
            <p class="section-desc">
                Nous accueillons familles, groupes scolaires et entreprises sur rendez-vous
            </p>
        </div>

        <div class="visites-grid">
            <div class="visite-card anim">
                <div class="visite-icon">👨‍👩‍👧‍👦</div>
                <h3>Famille</h3>
                <p>Une expérience inoubliable pour petits et grands dans un cadre naturel exceptionnel.</p>
                <ul>
                    <li>✓ Visite guidée complète</li>
                    <li>✓ Interaction avec les animaux</li>
                    <li>✓ Photos souvenirs</li>
                </ul>
                <div class="visite-tarif">Sur demande</div>
                <a href="<?php echo e(route('vitrine.contact')); ?>" class="btn-outline-white btn-full">
                    Réserver
                </a>
            </div>

            <div class="visite-card featured anim">
                <div class="featured-pill">Populaire</div>
                <div class="visite-icon">🏫</div>
                <h3>Groupe Scolaire</h3>
                <p>Sortie pédagogique enrichissante pour sensibiliser les jeunes à la biodiversité.</p>
                <ul>
                    <li>✓ Visite éducative adaptée</li>
                    <li>✓ Présentation des espèces</li>
                    <li>✓ Atelier découverte</li>
                    <li>✓ Documentation pédagogique</li>
                </ul>
                <div class="visite-tarif">Sur demande</div>
                <a href="<?php echo e(route('vitrine.contact')); ?>" class="btn-white btn-full">
                    Réserver
                </a>
            </div>

            <div class="visite-card anim">
                <div class="visite-icon">🏢</div>
                <h3>Entreprise</h3>
                <p>Team building et événements dans un cadre unique et mémorable à Bayakh.</p>
                <ul>
                    <li>✓ Espace privatisable</li>
                    <li>✓ Programme personnalisé</li>
                    <li>✓ Restauration possible</li>
                </ul>
                <div class="visite-tarif">Sur devis</div>
                <a href="<?php echo e(route('vitrine.contact')); ?>" class="btn-outline-white btn-full">
                    Nous contacter
                </a>
            </div>
        </div>

        <div class="horaires-bar">
            <div class="horaire">
                <span>📅</span>
                <div>
                    <strong>Lundi – Vendredi</strong>
                    <p>8h00 – 17h00</p>
                </div>
            </div>
            <div class="h-sep"></div>
            <div class="horaire">
                <span>📅</span>
                <div>
                    <strong>Samedi</strong>
                    <p>8h00 – 13h00</p>
                </div>
            </div>
            <div class="h-sep"></div>
            <div class="horaire">
                <span>📍</span>
                <div>
                    <strong>Adresse</strong>
                    <p>Bayakh, Thiès, Sénégal</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA CONTACT -->
<section class="section cta-contact">
    <div class="container">
        <h2>Intéressé par un de nos animaux ?</h2>
        <p>Contactez-nous pour toute demande d'achat, de visite ou de renseignement.</p>
        <a href="<?php echo e(route('vitrine.contact')); ?>" class="btn btn-primary">
            Nous contacter
        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vitrine', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/vitrine/accueil.blade.php ENDPATH**/ ?>