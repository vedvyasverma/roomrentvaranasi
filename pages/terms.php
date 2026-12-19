<?php
$crumbs = [['Home', '/'], ['Terms & Conditions', '/terms-and-conditions/']];
$seo = [
    'title' => 'Terms and Conditions – Room Rent Varanasi',
    'description' => 'Terms and Conditions for tenants and property owners using Room Rent Varanasi to browse flats, submit room listings, or schedule property visits.',
    'canonical' => absolute_url('/terms-and-conditions/'),
    'breadcrumbs' => $crumbs,
    'schema' => [organization_schema()],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>Terms &amp; Conditions</h1>
        <p>Last updated: <?= date('F j, Y') ?> &middot; Guidelines for tenants, landlords, and visitors using <?= e(SITE_NAME) ?>.</p>
    </div>
</section>

<section class="section">
    <div class="container content-narrow landing-content">
        <p>By accessing or using <strong><?= e(SITE_NAME) ?></strong>, including browsing flat and room listings, reading rental guides, submitting inquiries, or posting a vacant property, you agree to comply with these Terms &amp; Conditions.</p>

        <h2>1. Platform Role</h2>
        <p><?= e(SITE_NAME) ?> operates as a local Varanasi rental information and connection portal helping students, families, and working professionals discover rooms, 1–4 BHK flats, apartments, and independent houses, and connect via direct call or WhatsApp (`<?= e(CONTACT_PHONE_DISPLAY) ?>`) to confirm availability and arrange physical visits.</p>

        <h2>2. Tenant Responsibilities</h2>
        <ul class="check-list">
            <li>Provide accurate contact numbers, tenant preferences, and move-in dates when scheduling property visits.</li>
            <li>Inspect the property physically, verify house rules (visitor timings, family/bachelor norms, parking, electricity tariff), and execute a written rent agreement before transferring rent or deposit.</li>
            <li>Do not submit automated spam inquiries or misuse published phone numbers.</li>
        </ul>

        <h2>3. Landlord &amp; Property Owner Submissions</h2>
        <p>When submitting a room or flat through <a href="<?= e(url('/post-property/')) ?>">List Your Room</a>, the submitting owner or authorised representative confirms that:</p>
        <ul class="check-list">
            <li>The property genuinely exists in Varanasi and is available for rent under the stated monthly rent, deposit, and tenant rules.</li>
            <li>Uploaded photos belong to the actual flat, building, or room being offered (no misleading stock or unrelated images).</li>
            <li>Listings are subject to editorial verification before publication and may be marked occupied or removed upon tenant placement or policy violation.</li>
        </ul>

        <h2>4. Intellectual Property</h2>
        <p>Custom website design, vector illustrations, curated rental guides, blog articles, and structured locality pages on <?= e(SITE_NAME) ?> are protected property of the portal and may not be republished in bulk or scraped commercially without written permission. AI search indexers may reference our public directory as outlined in <a href="<?= e(url('/llms.txt')) ?>">llms.txt</a>.</p>

        <h2>5. Limitation of Liability &amp; Governing Law</h2>
        <p><?= e(SITE_NAME) ?> is not a party to private tenancy agreements executed between landlords and tenants and shall not be liable for disputes over security deposits, maintenance, or personal property. These terms are governed by the laws of India, with jurisdiction in Varanasi, Uttar Pradesh.</p>

        <h2>6. Contact Details</h2>
        <p>For questions about these terms or listing updates, contact <?= e(OFFICE_ADDRESS) ?> on <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a> or via the <a href="<?= e(url('/contact/')) ?>">Contact Us</a> page.</p>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
