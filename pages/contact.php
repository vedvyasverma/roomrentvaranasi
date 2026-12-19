<?php
$errors = [];
$form = ['name' => '', 'phone' => '', 'locality' => 'Lanka', 'budget' => '₹5,000 – ₹10,000', 'tenant_type' => 'Students (Boys)', 'message' => ''];
$budgets = ['Under ₹5,000', '₹5,000 – ₹10,000', '₹10,000 – ₹15,000', '₹15,000 – ₹25,000', '₹25,000+'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security session expired. Please submit again.';
    } else {
        foreach (array_keys($form) as $f) {
            $form[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        if (mb_strlen($form['name']) < 2) {
            $errors[] = 'Please enter your name.';
        }
        if (strlen(preg_replace('/\D+/', '', $form['phone'])) < 10) {
            $errors[] = 'Please enter a valid 10-digit phone or WhatsApp number.';
        }
        if (mb_strlen($form['message']) < 5) {
            $errors[] = 'Please tell us briefly what kind of room you need.';
        }
        if (empty($errors)) {
            add_inquiry([
                'type' => 'general_contact',
                'listing_id' => '',
                'listing_title' => 'Custom Requirement (' . $form['budget'] . ')',
                'locality' => $form['locality'],
                'name' => $form['name'],
                'phone' => $form['phone'],
                'move_in_date' => 'ASAP',
                'tenant_type' => $form['tenant_type'],
                'message' => $form['message'] . ' [Budget: ' . $form['budget'] . ']',
            ]);
            set_flash('success', 'Requirement received! Our Varanasi team will call or WhatsApp you shortly.');
            redirect(url('/contact/'));
        }
    }
}

$crumbs = [['Home', '/'], ['Contact', '/contact/']];
$seo = [
    'title' => 'Contact Room Rent Varanasi – Get Room Options on WhatsApp',
    'description' => 'Tell us your area, budget and move-in date and get matching rooms for rent in Varanasi on WhatsApp. Call ' . CONTACT_PHONE_DISPLAY . ' or visit us near BHU Lanka Gate.',
    'canonical' => absolute_url('/contact/'),
    'breadcrumbs' => $crumbs,
    'schema' => [organization_schema()],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>Contact Room Rent Varanasi</h1>
        <p>Didn't find the right room? Share your area, budget and move-in date – we'll send matching rooms for rent in Varanasi on WhatsApp.</p>
    </div>
</section>

<section class="section">
    <div class="container detail-layout">
        <div class="form-card">
            <h2>Tell Us What You Need</h2>
            <?php if ($errors): ?>
                <div class="alert alert-error"><div><?php foreach ($errors as $err): ?><div>• <?= e($err) ?></div><?php endforeach; ?></div></div>
            <?php endif; ?>
            <form method="post" action="<?= e(url('/contact/')) ?>" class="filter-stack">
                <?= csrf_field() ?>
                <div class="form-grid-2">
                    <div class="field">
                        <label for="c-name">Full Name *</label>
                        <input id="c-name" type="text" name="name" required value="<?= e($form['name']) ?>" autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="c-phone">Phone / WhatsApp *</label>
                        <input id="c-phone" type="tel" name="phone" required value="<?= e($form['phone']) ?>" placeholder="+91 98XXXXXXXX" autocomplete="tel">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="field">
                        <label for="c-locality">Preferred Area</label>
                        <select id="c-locality" name="locality">
                            <?php foreach (LOCALITIES as $name): ?>
                                <option value="<?= e($name) ?>" <?= $form['locality'] === $name ? 'selected' : '' ?>><?= e($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="c-budget">Monthly Budget</label>
                        <select id="c-budget" name="budget">
                            <?php foreach ($budgets as $b): ?>
                                <option value="<?= e($b) ?>" <?= $form['budget'] === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field">
                    <label for="c-tenant">Tenant Profile</label>
                    <select id="c-tenant" name="tenant_type">
                        <?php foreach (TENANT_TYPES as $tt): ?>
                            <option value="<?= e($tt) ?>" <?= $form['tenant_type'] === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="c-msg">Your Requirement *</label>
                    <textarea id="c-msg" name="message" rows="4" required placeholder="e.g. Single room with attached bathroom and Wi-Fi near BHU from next Monday"><?= e($form['message']) ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Send Requirement</button>
            </form>
        </div>

        <aside class="booking-sidebar">
            <h2 class="aside-title">Varanasi Support Desk</h2>
            <ul class="contact-list">
                <li><strong class="icon-row"><?= icon('map-pin') ?> Address</strong><?= e(OFFICE_ADDRESS) ?></li>
                <li><strong class="icon-row"><?= icon('phone') ?> Phone</strong><a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>"><?= e(CONTACT_PHONE_DISPLAY) ?></a></li>
                <li><strong class="icon-row"><?= icon('mail') ?> Email</strong><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
                <li><strong class="icon-row"><?= icon('clock') ?> Hours</strong><?= e(OFFICE_HOURS) ?></li>
            </ul>
            <a href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room/flat chahiye.')) ?>" target="_blank" rel="noopener nofollow" class="btn btn-whatsapp btn-block"><?= icon('whatsapp') ?> WhatsApp Us</a>
            <a href="<?= e(url('/post-property/')) ?>" class="btn btn-outline btn-block" style="margin-top:8px;"><?= icon('home') ?> List a Room</a>
            <?php if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== ''): ?>
                <a href="<?= e(GMB_REVIEW_URL) ?>" target="_blank" rel="noopener nofollow" class="btn btn-google-review btn-block" style="margin-top:8px;"><?= icon('star') ?> Rate Us on Google</a>
            <?php endif; ?>
        </aside>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
