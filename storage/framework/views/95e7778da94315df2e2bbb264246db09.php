<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Ferme Parc BDD'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Ferme Parc BDD - Bayakh, Sénégal'); ?>">
    <!-- ⭐ Polices identiques à la landing page -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        :root {
            --vert:       #166534;
            --vert-vif:   #16a34a;
            --vert-clair: #dcfce7;
            --vert-pale:  #f0fdf4;
            --vert-dark:  #14532d;
            --blanc:      #ffffff;
            --gris:       #6b7280;
            --gris-clair: #f9fafb;
            --noir:       #1f2937;
            --font-t:     'Playfair Display', Georgia, serif;
            --font-b:     'Inter', system-ui, sans-serif;
            --shadow:     0 4px 16px rgba(0,0,0,0.08);
            --shadow-lg:  0 16px 40px rgba(0,0,0,0.14);
            --radius:     16px;
            --transition: all 0.3s ease;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: var(--font-b); color: var(--noir); background: var(--blanc); line-height: 1.6; overflow-x: hidden; }
        img { max-width: 100%; height: auto; display: block; }
        a { text-decoration: none; color: inherit; transition: var(--transition); }
        ul { list-style: none; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 13px 28px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; cursor: pointer; border: 2px solid transparent; transition: var(--transition); white-space: nowrap; }
        .btn-primary { background: var(--vert-vif); color: var(--blanc); border-color: var(--vert-vif); }
        .btn-primary:hover { background: var(--vert-dark); border-color: var(--vert-dark); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(22,163,74,0.3); }
        .btn-outline { background: transparent; color: var(--blanc); border-color: rgba(255,255,255,0.6); }
        .btn-outline:hover { background: rgba(255,255,255,0.15); border-color: var(--blanc); }
        .section { padding: 96px 0; }
        .badge-label { display: inline-block; background: var(--vert-clair); color: var(--vert-dark); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; padding: 6px 16px; border-radius: 50px; margin-bottom: 14px; }
        .section-header { text-align: center; margin-bottom: 56px; }
        .section-title { font-family: var(--font-t); font-size: clamp(2rem, 4vw, 2.8rem); color: var(--noir); line-height: 1.2; margin-bottom: 14px; }
        .section-desc { color: var(--gris); max-width: 520px; margin: 0 auto; font-size: 1rem; }

        /* NAVBAR */
        .navbar { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; padding: 18px 0; transition: var(--transition); }
        .navbar.scrolled { background: var(--blanc); box-shadow: var(--shadow); padding: 12px 0; }
        .navbar.scrolled .nav-links a { color: var(--noir); }
        .navbar.scrolled .nav-logo { color: var(--vert-dark); }
        .navbar.scrolled .nav-toggle span { background: var(--noir); }
        .nav-container { max-width: 1200px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; }
        .nav-logo { font-family: var(--font-t); font-size: 1.2rem; font-weight: 700; color: var(--blanc); display: flex; align-items: center; gap: 10px; }
        .nav-logo img { height: 44px; width: 44px; object-fit: contain; border-radius: 8px; }
        .nav-links { display: flex; gap: 32px; align-items: center; }
        .nav-links a { color: rgba(255,255,255,0.9); font-weight: 500; font-size: 0.9rem; position: relative; }
        .nav-links a.active, .nav-links a:hover { color: #4ade80; }
        .nav-links a::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px; background: var(--vert-vif); transition: var(--transition); }
        .nav-links a:hover::after { width: 100%; }
        .nav-toggle { display: none; flex-direction: column; gap: 5px; background: none; border: none; cursor: pointer; padding: 4px; }
        .nav-toggle span { display: block; width: 24px; height: 2px; background: var(--blanc); border-radius: 2px; transition: var(--transition); }

        /* FOOTER */
        .footer { background: var(--noir); color: rgba(255,255,255,0.65); padding: 60px 0 0; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 40px; padding-bottom: 40px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .footer-brand img { height: 44px; width: 44px; object-fit: contain; border-radius: 8px; margin-bottom: 12px; }
        .footer-brand h3 { font-family: var(--font-t); color: var(--blanc); font-size: 1.1rem; margin-bottom: 6px; }
        .footer h4 { color: var(--blanc); font-size: 0.84rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 16px; }
        .footer ul { display: flex; flex-direction: column; gap: 8px; }
        .footer ul a { font-size: 0.88rem; }
        .footer ul a:hover { color: #4ade80; padding-left: 4px; }
        .footer p { font-size: 0.88rem; margin-bottom: 6px; }
        .footer-bottom { padding: 18px 0; text-align: center; font-size: 0.78rem; }

        /* ANIMATIONS */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes bounce { 0%, 100% { transform: translateX(-50%) translateY(0); } 50% { transform: translateX(-50%) translateY(8px); } }
        .anim { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
        .anim.visible { opacity: 1; transform: translateY(0); }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .nav-links { display: none; position: fixed; inset: 0; background: var(--vert-dark); flex-direction: column; align-items: center; justify-content: center; gap: 28px; z-index: 999; }
            .nav-links.open { display: flex; }
            .nav-links a { font-size: 1.2rem; color: var(--blanc); }
            .nav-toggle { display: flex; z-index: 1000; }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 28px; }
        }
        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
            .section { padding: 64px 0; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="<?php echo e(route('accueil')); ?>" class="nav-logo">
            <?php if(file_exists(public_path('images/logo.png'))): ?>
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Ferme Parc BDD">
            <?php endif; ?>
                Ferme Parc BDD
        </a>
        <ul class="nav-links" id="nav-links">
            <li>
                <a href="<?php echo e(route('accueil')); ?>"
                   class="<?php echo e(request()->routeIs('accueil') ? 'active' : ''); ?>">
                    Accueil
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('vitrine.animaux')); ?>"
                   class="<?php echo e(request()->routeIs('vitrine.animaux*') ? 'active' : ''); ?>">
                    Nos animaux
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('vitrine.galerie')); ?>"
                   class="<?php echo e(request()->routeIs('vitrine.galerie') ? 'active' : ''); ?>">
                    Galerie
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('vitrine.apropos')); ?>"
                   class="<?php echo e(request()->routeIs('vitrine.apropos') ? 'active' : ''); ?>">
                    À propos
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('vitrine.faq')); ?>"
                   class="<?php echo e(request()->routeIs('vitrine.faq') ? 'active' : ''); ?>">
                    FAQ
                </a>
            </li>
            <li>
                <a href="<?php echo e(route('vitrine.contact')); ?>"
                   class="<?php echo e(request()->routeIs('vitrine.contact') ? 'active' : ''); ?>">
                    Contact
                </a>
            </li>
        </ul>
        <button class="nav-toggle" id="nav-toggle">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- CONTENU -->
<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <?php if(file_exists(public_path('images/logo.png'))): ?>
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo">
                <?php endif; ?>
                <h3>Ferme Parc BDD</h3>
                <p>Une fierté africaine à visiter au Sénégal</p>
            </div>
            <div>
                <h4>Navigation</h4>
                <ul>
                    <li><a href="<?php echo e(route('accueil')); ?>">Accueil</a></li>
                    <li><a href="<?php echo e(route('vitrine.animaux')); ?>">Nos animaux</a></li>
                    <li><a href="<?php echo e(route('vitrine.galerie')); ?>">Galerie</a></li>
                    <li><a href="<?php echo e(route('vitrine.apropos')); ?>">À propos</a></li>
                    <li><a href="<?php echo e(route('vitrine.faq')); ?>">FAQ</a></li>
                    <li><a href="<?php echo e(route('vitrine.contact')); ?>">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Nos animaux</h4>
                <ul>
                    <li><a href="<?php echo e(route('vitrine.animaux')); ?>">Bovins</a></li>
                    <li><a href="<?php echo e(route('vitrine.animaux')); ?>">Caprins & Ovins</a></li>
                    <li><a href="<?php echo e(route('vitrine.animaux')); ?>">Oiseaux</a></li>
                    <li><a href="<?php echo e(route('vitrine.animaux')); ?>">Grands animaux</a></li>
                    <li><a href="<?php echo e(route('vitrine.animaux')); ?>">Reptiles</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <p>📍 Bayakh, Thiès, Sénégal</p>
                <p>📞 +221 XX XXX XX XX</p>
                <p>✉️ contact@ferme-bdd.sn</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© <?php echo e(date('Y')); ?> Ferme Parc BDD — Tous droits réservés</p>
        </div>
    </div>
</footer>

<script>
// Navbar scroll
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
});

// Menu mobile
const toggle = document.getElementById('nav-toggle');
const links  = document.getElementById('nav-links');
toggle.addEventListener('click', () => links.classList.toggle('open'));
links.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => links.classList.remove('open'));
});

// Animations scroll
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.anim').forEach(el => observer.observe(el));
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/layouts/vitrine.blade.php ENDPATH**/ ?>