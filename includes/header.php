<?php
$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? 'Find verified rooms, PGs, hostels, and flats on rent in Varanasi near BHU Lanka, Assi Ghat, Durgakund, Sigra, Mahmoorganj, and Ravindrapuri.';
$prefix = base_prefix();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($prefix . 'assets/css/styles.css') ?>">
</head>
<body>
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <span>📍 Serving BHU Lanka, Assi Ghat, Sigra, Durgakund, Mahmoorganj &amp; All Varanasi</span>
        </div>
        <div class="topbar-right">
            <a href="tel:<?= e(CONTACT_PHONE_RAW) ?>">📞 <?= e(CONTACT_PHONE_DISPLAY) ?></a>
            <span class="sep">|</span>
            <a href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room rent chahiye.')) ?>" target="_blank" rel="noopener">💬 WhatsApp Help</a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e($prefix . 'index.php') ?>" class="brand">
            <span class="brand-mark" aria-hidden="true">🏠</span>
            <span class="brand-text">
                <strong><?= e(SITE_NAME) ?></strong>
                <small>Kashi's Verified Rental Portal</small>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Toggle Menu" aria-expanded="false" data-nav-toggle>
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" data-main-nav>
            <a href="<?= e($prefix . 'index.php') ?>" class="<?= active_nav('index.php') ?>">Home</a>
            <a href="<?= e($prefix . 'listings.php') ?>" class="<?= active_nav('listings.php') ?>">Browse Rooms</a>
            <a href="<?= e($prefix . 'areas.php') ?>" class="<?= active_nav('areas.php') ?>">Varanasi Areas</a>
            <a href="<?= e($prefix . 'post-property.php') ?>" class="<?= active_nav('post-property.php') ?>">Post Property</a>
            <a href="<?= e($prefix . 'contact.php') ?>" class="<?= active_nav('contact.php') ?>">Contact</a>
            <a href="<?= e($prefix . 'admin/index.php') ?>" class="nav-admin-link">Admin</a>
            <a href="<?= e($prefix . 'post-property.php') ?>" class="btn btn-primary btn-sm nav-cta">+ List Room Free</a>
        </nav>
    </div>
</header>

<?php if ($flash): ?>
    <div class="container flash-wrap">
        <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
            <span><?= e($flash['message']) ?></span>
            <button type="button" class="alert-close" aria-label="Close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    </div>
<?php endif; ?>
