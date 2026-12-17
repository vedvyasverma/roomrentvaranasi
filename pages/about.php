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
        <p>Every year thousands of students arrive in Varanasi for BHU, Kashi Vidyapith, Sampurnanand Sanskrit University and the city's coaching centres, and many professionals and families move here for work. Most of them start the same way – walking lanes in Lanka, Durgakund or Sigra, looking for "To-Let" boards and calling numbers one by one.</p>
        <p>Room Rent Varanasi brings those rooms online. Each listing has real photos, the monthly rent, security deposit, furnishing, house rules and the nearest landmark, so you can shortlist from your phone and only visit rooms that genuinely fit.</p>

        <h2>What We Do</h2>
        <ul class="check-list">
            <li>List 1–4 BHK flats, independent houses, single rooms &amp; PGs across 23 Varanasi areas</li>
            <li>Check listing details and photos before marking them verified</li>
            <li>Let tenants call or WhatsApp owners directly</li>
            <li>Help owners list rooms for free and reach genuine tenants</li>
            <li>Publish honest area guides with typical rent and local tips</li>
        </ul>

        <h2>Areas We Cover</h2>
        <div class="link-cloud">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat in ' . $lp['name'] : 'Room in ' . $lp['name']) ?></a>
            <?php endforeach; ?>
        </div>

        <h2>Renting Safely in Varanasi</h2>
        <p>Always visit the room before paying, get a written rent agreement, ask for a receipt for the deposit, confirm the electricity rate per unit and complete police verification of tenants as required. If anything about a listing looks wrong, <a href="<?= e(url('/contact/')) ?>">contact us</a> and we will review it.</p>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
