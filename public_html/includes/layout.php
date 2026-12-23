<?php
$siteName = 'Pandora Deployed Inc';
$siteDescription = 'Software, renewable energy, research, and professional skills development.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($siteDescription) ?>">
    <meta name="theme-color" content="#101114">
    <title><?= e($title) ?> | <?= e($siteName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(url('assets/site.css')) ?>">
</head>
<body>
<header class="site-header">
    <nav class="container nav-shell" aria-label="Main navigation">
        <a class="brand" href="<?= e(url()) ?>" aria-label="Pandora Deployed Inc home">
            <svg class="brand-mark" viewBox="0 0 64 64" aria-hidden="true">
                <path d="M32 4 58 18 32 32 6 18 32 4Z" fill="none" stroke="currentColor" stroke-width="4"/>
                <path d="M6 18v28l14 9V27L6 18Z" fill="currentColor"/>
                <path d="M58 18v28L32 60V32l26-14Z" fill="none" stroke="currentColor" stroke-width="4"/>
                <path d="m36 34 17-9v18L36 52V34Z" fill="var(--gold)"/>
            </svg>
            <span>PANDORA<strong>DEPLOYED</strong><small>DIGITAL SERVICES</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-links">Menu</button>
        <div class="nav-links" id="primary-links">
            <a href="<?= e(url()) ?>">Home</a>
            <a href="<?= e(url('services')) ?>">Services</a>
            <a href="<?= e(url('projects')) ?>">Projects</a>
            <a href="<?= e(url('blog')) ?>">Blog</a>
            <a href="<?= e(url('careers')) ?>">Careers</a>
            <a href="<?= e(url('about')) ?>">About</a>
            <a href="<?= e(url('contact')) ?>">Contact</a>
            <a class="phone-link" href="tel:0726785925"><i class="bi bi-telephone"></i> 0726 789 525</a>
        </div>
    </nav>
</header>
<main>
    <?php if ($flashMessage !== null): ?>
        <div class="container flash-message flash-<?= e($flashMessage['kind'] ?? 'success') ?>" role="status"><?= e($flashMessage['message'] ?? '') ?></div>
    <?php endif; ?>
    <?= $content ?>
</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a class="footer-brand" href="<?= e(url()) ?>">PANDORA <strong>DEPLOYED INC</strong></a>
            <p>Unboxing potential through software, sustainable energy, research, and skills development.</p>
        </div>
        <div>
            <h2>Explore</h2>
            <a href="<?= e(url('services')) ?>">Services</a>
            <a href="<?= e(url('about')) ?>">About</a>
            <a href="<?= e(url('blog')) ?>">Knowledge hub</a>
            <a href="<?= e(url('careers')) ?>">Careers</a>
        </div>
        <div>
            <h2>Get in touch</h2>
            <p>Inquiries, quotations, and project consultations.</p>
            <a class="footer-phone" href="tel:0726785925">Call / text 0726 789 525</a>
        </div>
    <div>
        <h2>Get updates</h2>
        <form class="subscribe-form" method="post" action="<?= e(url('newsletter/subscribe')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e(current_path()) ?>">
            <label class="honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
            <label class="visually-hidden" for="footer-email">Email address</label>
            <input id="footer-email" type="email" name="email" placeholder="you@example.com" maxlength="190" required>
            <button class="button button-gold" type="submit">Subscribe</button>
        </form>
    </div>
    <div class="container footer-bottom">© <?= date('Y') ?> Pandora Deployed Inc. Your ideas. Our skills. Innovation.</div>
</footer>
<script src="<?= e(url('assets/site.js')) ?>" defer></script>
</body>
</html>
