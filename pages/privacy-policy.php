<?php
$crumbs = [['Home', '/'], ['Privacy Policy', '/privacy-policy/']];
$seo = [
    'title' => 'Privacy Policy – Room Rent Varanasi',
    'description' => 'Privacy Policy for Room Rent Varanasi explaining how inquiry details, property submission photos, cookies, and WhatsApp contact requests are handled.',
    'canonical' => absolute_url('/privacy-policy/'),
    'breadcrumbs' => $crumbs,
    'schema' => [organization_schema()],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>Privacy Policy</h1>
        <p>Last updated: <?= date('F j, Y') ?> &middot; Transparency on how <?= e(SITE_NAME) ?> handles your contact details and property submissions.</p>
    </div>
</section>

<section class="section">
    <div class="container content-narrow landing-content">
        <p>At <strong><?= e(SITE_NAME) ?></strong>, respecting the privacy of tenants, students, working professionals, families, and property owners in Banaras is important to us. This Privacy Policy describes what information we collect when you browse listings, send a room visit request, or list a property, and how we use and safeguard that information.</p>

        <h2>1. Information We Collect</h2>
        <ul class="check-list">
            <li><strong>Room Inquiry &amp; Callback Requests:</strong> Your name, phone or WhatsApp number, preferred locality, budget range, move-in timeline, and tenant profile when you submit a contact or visit scheduling form.</li>
            <li><strong>Owner Property Submissions:</strong> Owner or caretaker name, contact number, property address, monthly rent, deposit, furnishing, amenities, and property photos uploaded through the <a href="<?= e(url('/post-property/')) ?>">List Your Room</a> form.</li>
            <li><strong>Technical &amp; Session Data:</strong> Strictly necessary PHP session cookies used for CSRF form security and basic server request logs (IP address, browser user agent, requested URL) to maintain uptime and prevent spam.</li>
        </ul>

        <h2>2. How We Use Collected Information</h2>
        <p>We use submitted details strictly for connecting prospective tenants with matching flats or rooms in Varanasi, responding on call or WhatsApp (`<?= e(CONTACT_PHONE_DISPLAY) ?>`), publishing approved property listings, and preventing automated abuse.</p>
        <p>We <strong>do not sell or rent</strong> your personal phone number, email address, or property inquiry records to unrelated third-party telemarketers.</p>

        <h2>3. WhatsApp, Phone Calls &amp; External Services</h2>
        <p>Clicking a <em>Call</em> or <em>WhatsApp</em> button connects you directly through your device's dialer or WhatsApp. Messages sent via WhatsApp are governed by WhatsApp's own privacy policy. Our pages also load typography stylesheets from Google Fonts (`fonts.googleapis.com` / `fonts.gstatic.com`) for consistent visual rendering.</p>

        <h2>4. Data Retention &amp; Security</h2>
        <p>Uploaded listing images are validated for MIME type and file size on our server, and all inquiry forms are protected with CSRF tokens. Inquiry records are retained only as long as needed to coordinate visits and assist with Varanasi rental requirements.</p>

        <h2>5. Your Rights – Update or Removal</h2>
        <p>Property owners and visitors can request editing or immediate removal of any listing, photo, or inquiry record at any time. Reach us directly at:</p>
        <ul class="check-list">
            <li><strong>Phone / WhatsApp:</strong> <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a></li>
            <li><strong>Email:</strong> <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
            <li><strong>Office:</strong> <?= e(OFFICE_ADDRESS) ?> (<?= e(OFFICE_HOURS) ?>)</li>
        </ul>

        <p style="margin-top: 22px;">Related policies: <a href="<?= e(url('/terms-and-conditions/')) ?>">Terms &amp; Conditions</a> &middot; <a href="<?= e(url('/disclaimer/')) ?>">Listing Disclaimer</a> &middot; <a href="<?= e(url('/about-us/')) ?>">About Us</a></p>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
