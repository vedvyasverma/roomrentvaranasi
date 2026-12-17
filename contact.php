<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/storage.php';

$errors = [];
$form = [
    'name' => '',
    'phone' => '',
    'locality' => 'BHU Lanka',
    'budget' => '₹5,000 - ₹10,000',
    'tenant_type' => 'Students (Boys)',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security session expired. Please submit again.';
    } else {
        $form['name'] = trim((string) ($_POST['name'] ?? ''));
        $form['phone'] = trim((string) ($_POST['phone'] ?? ''));
        $form['locality'] = trim((string) ($_POST['locality'] ?? ''));
        $form['budget'] = trim((string) ($_POST['budget'] ?? ''));
        $form['tenant_type'] = trim((string) ($_POST['tenant_type'] ?? ''));
        $form['message'] = trim((string) ($_POST['message'] ?? ''));

        if (mb_strlen($form['name']) < 2) {
            $errors[] = 'Please enter your name.';
        }
        if (strlen(preg_replace('/\D+/', '', $form['phone'])) < 10) {
            $errors[] = 'Please enter a valid 10-digit phone or WhatsApp number.';
        }
        if (mb_strlen($form['message']) < 5) {
            $errors[] = 'Please tell us briefly what kind of room or flat you are looking for.';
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

            set_flash('success', 'Requirement received! Our Varanasi rental desk will call or WhatsApp you shortly.');
            redirect('contact.php');
        }
    }
}

$pageTitle = 'Contact & Custom Room Finder — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Contact <?= e(SITE_NAME) ?></h1>
        <p>Didn't find your exact budget or locality? Share your requirement and our Varanasi team will send matching room options.</p>
    </div>
</section>

<section class="section">
    <div class="container detail-layout">
        <div class="form-card">
            <h2 style="margin-bottom:6px;">Tell Us What You Need</h2>
            <p style="color:var(--ink-soft); margin:0 0 20px;">We'll call or WhatsApp you with verified available rooms in your preferred Varanasi neighborhood.</p>

            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <div>
                        <?php foreach ($errors as $err): ?>
                            <div>• <?= e($err) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form method="post" action="contact.php" class="filter-stack">
                <?= csrf_field() ?>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="c-name">Your Full Name *</label>
                        <input id="c-name" type="text" name="name" required value="<?= e($form['name']) ?>" placeholder="e.g. Priya Srivastava">
                    </div>
                    <div class="field">
                        <label for="c-phone">Phone / WhatsApp *</label>
                        <input id="c-phone" type="tel" name="phone" required value="<?= e($form['phone']) ?>" placeholder="+91 98XXXXXXXX">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="field">
                        <label for="c-locality">Preferred Locality</label>
                        <select id="c-locality" name="locality">
                            <?php foreach (VARANASI_LOCALITIES as $locName => $meta): ?>
                                <option value="<?= e($locName) ?>" <?= $form['locality'] === $locName ? 'selected' : '' ?>><?= e($locName) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="c-budget">Monthly Budget</label>
                        <select id="c-budget" name="budget">
                            <?php foreach (['Under ₹5,000', '₹5,000 - ₹10,000', '₹10,000 - ₹15,000', '₹15,000 - ₹25,000', '₹25,000+'] as $b): ?>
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
                    <label for="c-msg">Your Requirement Details *</label>
                    <textarea id="c-msg" name="message" rows="4" required placeholder="e.g. Need a clean single room with attached bathroom and Wi-Fi near BHU Lanka or Durgakund from next Monday..."><?= e($form['message']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Send Requirement</button>
            </form>
        </div>

        <aside class="booking-sidebar">
            <h3 style="font-size:1.25rem; margin-bottom:14px;">Varanasi Support Desk</h3>
            <div style="display:grid; gap:14px; font-size:0.94rem; color:var(--ink-soft);">
                <div>
                    <strong style="display:block; color:var(--ink);">📍 Office Address</strong>
                    <?= e(OFFICE_ADDRESS) ?>
                </div>
                <div>
                    <strong style="display:block; color:var(--ink);">📞 Call Helpline</strong>
                    <a href="tel:<?= e(CONTACT_PHONE_RAW) ?>" style="color:var(--accent); font-weight:700;"><?= e(CONTACT_PHONE_DISPLAY) ?></a>
                </div>
                <div>
                    <strong style="display:block; color:var(--ink);">✉️ Email</strong>
                    <a href="mailto:<?= e(CONTACT_EMAIL) ?>" style="color:var(--accent); font-weight:700;"><?= e(CONTACT_EMAIL) ?></a>
                </div>
                <div>
                    <strong style="display:block; color:var(--ink);">🕒 Visiting Hours</strong>
                    <?= e(OFFICE_HOURS) ?>
                </div>
            </div>

            <div style="margin-top:22px; display:grid; gap:10px;">
                <a href="<?= e(whatsapp_link('Namaste! Mujhe Varanasi me room/flat chahiye.')) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-block">💬 Instant WhatsApp Connect</a>
                <a href="post-property.php" class="btn btn-outline btn-block">🏡 List a Vacant Property</a>
            </div>
        </aside>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
