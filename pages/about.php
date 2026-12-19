<?php
$crumbs = [['Home', '/'], ['About Us', '/about-us/']];
$seo = [
    'title' => 'About Room Rent Varanasi – Local Room Rental Help in Banaras',
    'description' => 'Room Rent Varanasi is a local rental portal helping students, professionals and families find verified rooms, PGs and flats for rent across Varanasi.',
    'canonical' => absolute_url('/about-us/'),
    'breadcrumbs' => $crumbs,
    'schema' => [organization_schema()],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>About Room Rent Varanasi</h1>
        <p>A local, Varanasi-focused rental portal built to make finding a room simple and transparent.</p>
    </div>
</section>

<section class="section">
    <div class="container content-narrow landing-content">
        <p>Every year thousands of families, working professionals, government transferees and students arrive in Varanasi looking for clean, well-connected housing. Too often, finding a flat means walking lane after lane in search of "To-Let" boards or dealing with mismatched listings.</p>
        <p><?= e(SITE_NAME) ?> brings verified Banaras flats and independent rooms into one clear portal. Coordinated from our local desk on <?= e(OFFICE_ADDRESS) ?>, every property listing includes real room and apartment photos, transparent monthly rent, furnishing details, tenant preference and exact colony landmarks so you can shortlist from your phone before scheduling a visit.</p>

        <h2>What We Do</h2>
        <ul class="check-list">
            <li>List 1–4 BHK flats, 2 RK units, independent houses, duplexes &amp; single rooms across active Varanasi neighborhoods</li>
            <li>Review property photos, colony landmarks and monthly rents before publishing verified listings</li>
            <li>Let tenants call or WhatsApp our local desk on <?= e(CONTACT_PHONE_DISPLAY) ?> directly for live availability and site visits</li>
            <li>Help landlords post vacant flats for free and connect with genuine families and working professionals</li>
            <li>Publish practical Varanasi rental guides covering area comparisons, rent budgets, agreements and checklists</li>
        </ul>

        <h2>Areas We Cover</h2>
        <div class="link-cloud">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat in ' . $lp['name'] : 'Room in ' . $lp['name']) ?></a>
            <?php endforeach; ?>
        </div>

        <h2>Renting Safely in Varanasi</h2>
        <p>Always visit the flat or room in person before paying a token or deposit, get a written rent agreement, confirm sub-meter electricity billing and complete standard tenant verification. You can review our <a href="<?= e(url('/disclaimer/')) ?>">Disclaimer</a>, <a href="<?= e(url('/privacy-policy/')) ?>">Privacy Policy</a>, and <a href="<?= e(url('/terms-and-conditions/')) ?>">Terms &amp; Conditions</a>, or <a href="<?= e(url('/contact/')) ?>">contact us</a> anytime.</p>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
