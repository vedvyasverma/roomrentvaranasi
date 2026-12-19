<?php
$crumbs = [['Home', '/'], ['Disclaimer', '/disclaimer/']];
$seo = [
    'title' => 'Disclaimer – Verified Room & Flat Listings Varanasi',
    'description' => 'Disclaimer for Room Rent Varanasi regarding room rent estimates, security deposits, availability, photos, direct owner contact, and local rental checks.',
    'canonical' => absolute_url('/disclaimer/'),
    'breadcrumbs' => $crumbs,
    'schema' => [organization_schema()],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>Disclaimer</h1>
        <p>Important guidance on rental listings, pricing estimates, availability, and tenant verification across Varanasi.</p>
    </div>
</section>

<section class="section">
    <div class="container content-narrow landing-content">
        <p>All property listings, rent tables, area guides, blog articles, and photographs published on <strong><?= e(SITE_NAME) ?></strong> are provided in good faith for general informational and property shortlisting purposes across Varanasi (Banaras).</p>

        <h2>1. Availability, Rent &amp; Photos</h2>
        <p>While our desk reviews photos, locality landmarks, furnishing, and rent details supplied by landlords and caretakers (including properties coordinated through Dwivedi Infra Realty), room availability in busy colonies like Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur, Bhojubeer, and Chandmari changes daily.</p>
        <ul class="check-list">
            <li>Monthly rent, security deposit, electricity sub-meter tariff, and society maintenance charges remain subject to final confirmation at the time of inspection.</li>
            <li>Photos shown on a listing represent the flat, apartment, or colony at the time of capture; exact floor, furnishing setup, or unit allocation should be confirmed during a physical tour.</li>
            <li>Any listing currently occupied may remain temporarily indexed or hidden until renewed availability is verified.</li>
        </ul>

        <h2>2. Physical Inspection Before Payment</h2>
        <p><strong>Never pay a booking token or security deposit online without physically inspecting the flat or room</strong> and confirming the owner or authorised caretaker's identity. Before moving into any rental accommodation in Uttar Pradesh:</p>
        <ul class="check-list">
            <li>Visit the building in person and inspect water supply, power backup, parking space, and mobile signal inside the rooms.</li>
            <li>Sign a clear written 11-month rent agreement specifying monthly rent, deposit refund rules, notice period, and electricity rate per unit.</li>
            <li>Obtain a written receipt for every payment and complete standard local police verification with your landlord.</li>
        </ul>

        <h2>3. Educational &amp; Editorial Content</h2>
        <p>Our <a href="<?= e(url('/blog/')) ?>">Varanasi Rental Blog</a> and <a href="<?= e(url('/varanasi-areas/')) ?>">Area &amp; Rent Guide</a> share practical local rent ranges and checklists compiled from recent listings and neighborhood knowledge. They do not constitute legal or financial advice.</p>

        <h2>4. Report an Incorrect Listing</h2>
        <p>If any listing appears occupied, mispriced, or inaccurate, please alert our Varanasi desk immediately at <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a> or through our <a href="<?= e(url('/contact/')) ?>">Contact page</a> so we can inspect and update it promptly.</p>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
