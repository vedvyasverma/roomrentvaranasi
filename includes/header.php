<?php
/** @var array $seo */
$seo = array_merge(seo_defaults(), $seo ?? []);
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$canonical = $seo['canonical'] ?? absolute_url(substr($currentPath, strlen(rtrim(BASE_PATH, '/'))) ?: '/');
$ogImage = absolute_url(asset_url($seo['og_image']));
$flash = get_flash();
$schemas = $seo['schema'];
if (!empty($seo['breadcrumbs'])) {
    $schemas[] = breadcrumb_schema($seo['breadcrumbs']);
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($seo['title']) ?></title>
    <meta name="description" content="<?= e($seo['description']) ?>">
    <meta name="robots" content="<?= e($seo['robots']) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="geo.region" content="IN-UP">
    <meta name="geo.placename" content="Varanasi">
    <meta name="theme-color" content="#C85A28">

    <meta property="og:type" content="<?= e($seo['og_type']) ?>">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="<?= e($seo['title']) ?>">
    <meta property="og:description" content="<?= e($seo['description']) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($seo['title']) ?>">
    <meta name="twitter:description" content="<?= e($seo['description']) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" href="<?= e(asset_url('assets/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php if (!empty($seo['preload_image'])): ?>
        <link rel="preload" as="image" href="<?= e(asset_url($seo['preload_image'])) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/styles.css')) ?>?v=7">
    <?php foreach ($schemas as $schema): ?>
        <?= json_ld($schema) . "\n" ?>
    <?php endforeach; ?>
</head>
<body>
<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-left">
            <span class="icon-row"><?= icon('map-pin') ?> Flats &amp; rooms for rent in Varanasi – Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur, Bhojubeer &amp; more</span>
        </div>
        <div class="topbar-right">
            <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>" class="icon-row"><?= icon('phone') ?> <?= e(CONTACT_PHONE_DISPLAY) ?></a>
            <span class="sep">|</span>
            <a href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room rent chahiye.')) ?>" target="_blank" rel="noopener nofollow" class="icon-row"><?= icon('whatsapp') ?> WhatsApp</a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e(url('/')) ?>" class="brand" aria-label="<?= e(SITE_NAME) ?> home">
            <span class="brand-mark" aria-hidden="true"><?= brand_logo_svg() ?></span>
            <span class="brand-text">
                <strong><?= e(SITE_NAME) ?></strong>
                <small>Rooms, PGs &amp; Flats in Varanasi</small>
            </span>
        </a>

        <button class="nav-toggle" type="button" aria-label="Toggle menu" aria-expanded="false" data-nav-toggle>
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" data-main-nav aria-label="Main navigation">
            <a href="<?= e(url('/')) ?>" class="<?= nav_class('/') ?>">Home</a>
            <a href="<?= e(url('/rooms/')) ?>" class="<?= nav_class('/rooms/') ?>">All Rooms</a>
            <div class="nav-dropdown">
                <a href="<?= e(url('/varanasi-areas/')) ?>" class="<?= nav_class('/varanasi-areas/') ?> nav-drop-trigger">Areas <?= icon('chevron-down') ?></a>
                <div class="nav-dropdown-menu">
                    <?php foreach (active_locality_pages() as $key => $lp): ?>
                        <a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat for Rent in ' . $lp['name'] : 'Room for Rent in ' . $lp['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="<?= e(landing_url('2bhk-flat')) ?>" class="<?= nav_class(landing_url('2bhk-flat')) ?>">2 BHK Flats</a>
            <a href="<?= e(landing_url('1bhk-flat')) ?>" class="<?= nav_class(landing_url('1bhk-flat')) ?>">1 BHK Flats</a>
            <a href="<?= e(url('/blog/')) ?>" class="<?= nav_class('/blog/') ?>">Blog</a>
            <a href="<?= e(url('/contact/')) ?>" class="<?= nav_class('/contact/') ?>">Contact</a>
            <a href="<?= e(url('/post-property/')) ?>" class="btn btn-primary btn-sm nav-cta">+ List Your Room</a>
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
<main id="main">
