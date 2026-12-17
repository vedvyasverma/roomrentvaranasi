<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/storage.php';

$id = trim((string) ($_GET['id'] ?? ''));
$room = $id !== '' ? find_listing($id) : null;

if (!$room) {
    http_response_code(404);
    $pageTitle = 'Property Not Found — ' . SITE_NAME;
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="section">
        <div class="container">
            <div class="empty-state">
                <h1>Property Not Found</h1>
                <p style="color:var(--ink-soft); margin:10px 0 20px;">
                    The room or flat you are looking for may have been rented out or removed.
                </p>
                <a href="listings.php" class="btn btn-primary">Browse Available Rooms in Varanasi</a>
            </div>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$errors = [];
$form = [
    'name' => '',
    'phone' => '',
    'move_in_date' => date('Y-m-d', strtotime('+3 days')),
    'tenant_type' => $room['tenant_type'] ?? 'Students (Boys)',
    'message' => 'Namaste! I would like to schedule a visit for this property.',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security session expired. Please submit the form again.';
    } else {
        $form['name'] = trim((string) ($_POST['name'] ?? ''));
        $form['phone'] = trim((string) ($_POST['phone'] ?? ''));
        $form['move_in_date'] = trim((string) ($_POST['move_in_date'] ?? ''));
        $form['tenant_type'] = trim((string) ($_POST['tenant_type'] ?? ''));
        $form['message'] = trim((string) ($_POST['message'] ?? ''));

        if (mb_strlen($form['name']) < 2) {
            $errors[] = 'Please enter your full name.';
        }
        if (strlen(preg_replace('/\D+/', '', $form['phone'])) < 10) {
            $errors[] = 'Please enter a valid 10-digit phone or WhatsApp number.';
        }

        if (empty($errors)) {
            add_inquiry([
                'type' => 'visit_booking',
                'listing_id' => $room['id'],
                'listing_title' => $room['title'],
                'locality' => $room['locality'],
                'name' => $form['name'],
                'phone' => $form['phone'],
                'move_in_date' => $form['move_in_date'],
                'tenant_type' => $form['tenant_type'],
                'message' => $form['message'],
            ]);
            set_flash('success', 'Visit request submitted! Our Varanasi desk / owner will contact you shortly on ' . $form['phone'] . '.');
            redirect('room.php?id=' . urlencode($room['id']) . '#visit-form');
        }
    }
}

$images = $room['images'] ?? ['assets/images/room-bhu-lanka.jpg'];
$waMsg = 'Namaste! Mujhe "' . ($room['title'] ?? '') . '" (' . ($room['locality'] ?? '') . ', ' . format_inr($room['rent'] ?? 0) . '/mo) dekhna hai. Kab visit kar sakte hain?';
$related = array_values(array_filter(
    filter_listings([]),
    static fn(array $r): bool => ($r['id'] ?? '') !== $room['id']
));
usort($related, static function (array $a, array $b) use ($room): int {
    $aSame = ($a['locality'] ?? '') === ($room['locality'] ?? '') ? 1 : 0;
    $bSame = ($b['locality'] ?? '') === ($room['locality'] ?? '') ? 1 : 0;
    return $bSame <=> $aSame;
});
$related = array_slice($related, 0, 3);

$pageTitle = $room['title'] . ' — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: 28px;">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
            <a href="index.php">Home</a> &rsaquo;
            <a href="listings.php">Browse Rooms</a> &rsaquo;
            <a href="listings.php?locality=<?= urlencode((string) ($room['locality'] ?? '')) ?>"><?= e($room['locality'] ?? 'Varanasi') ?></a> &rsaquo;
            <span><?= e($room['property_type'] ?? 'Room') ?></span>
        </nav>

        <div class="detail-layout">
            <div>
                <div class="gallery-main" id="galleryMainBox" title="Click to enlarge">
                    <img id="galleryMainImg" src="<?= e(asset_url($images[0])) ?>" alt="<?= e($room['title']) ?>">
                </div>

                <?php if (count($images) > 1): ?>
                    <div class="gallery-thumbs">
                        <?php foreach ($images as $idx => $imgPath): ?>
                            <button type="button"
                                    class="gallery-thumb <?= $idx === 0 ? 'active' : '' ?>"
                                    data-gallery-thumb
                                    data-src="<?= e(asset_url($imgPath)) ?>">
                                <img src="<?= e(asset_url($imgPath)) ?>" alt="Photo <?= (int) ($idx + 1) ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="detail-card">
                    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:10px;">
                        <?php if (!empty($room['verified'])): ?>
                            <span class="badge badge-verified">✓ Verified Listing</span>
                        <?php endif; ?>
                        <span class="badge badge-type"><?= e($room['property_type'] ?? 'Room') ?></span>
                        <span class="status-pill status-<?= strtolower((string) ($room['availability'] ?? 'available')) ?>">
                            <?= e($room['availability'] ?? 'Available') ?>
                        </span>
                    </div>

                    <h1 style="font-size: clamp(1.45rem, 2.5vw, 2rem);"><?= e($room['title']) ?></h1>
                    <p style="color:var(--ink-soft); margin:4px 0 0;">
                        📍 <strong><?= e($room['locality']) ?></strong> — <?= e($room['landmark'] ?? 'Varanasi') ?>
                    </p>

                    <div class="specs-grid">
                        <div class="spec-box">
                            <small>Monthly Rent</small>
                            <strong><?= e(format_inr($room['rent'] ?? 0)) ?>/mo</strong>
                        </div>
                        <div class="spec-box">
                            <small>Security Deposit</small>
                            <strong><?= e(format_inr($room['deposit'] ?? 0)) ?></strong>
                        </div>
                        <div class="spec-box">
                            <small>Preferred Tenants</small>
                            <strong><?= e($room['tenant_type'] ?? 'All Tenants') ?></strong>
                        </div>
                        <div class="spec-box">
                            <small>Furnishing</small>
                            <strong><?= e($room['furnishing'] ?? 'Semi-Furnished') ?></strong>
                        </div>
                        <div class="spec-box">
                            <small>Floor &amp; Size</small>
                            <strong><?= e($room['floor'] ?? '1st Floor') ?><?= !empty($room['area_sqft']) ? ' · ' . (int) $room['area_sqft'] . ' sq.ft' : '' ?></strong>
                        </div>
                        <div class="spec-box">
                            <small>Minimum Stay</small>
                            <strong><?= e($room['min_stay'] ?? '3 Months') ?></strong>
                        </div>
                    </div>

                    <h3>About This Property</h3>
                    <p style="color:var(--ink-soft); white-space:pre-line;"><?= e($room['description'] ?? '') ?></p>

                    <?php if (!empty($room['amenities'])): ?>
                        <h3 style="margin-top:22px;">Included Amenities</h3>
                        <div class="amenities-full">
                            <?php foreach ($room['amenities'] as $am): ?>
                                <div class="amenity-item">✓ <?= e($am) ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($room['house_rules'])): ?>
                        <h3 style="margin-top:22px;">House Rules &amp; Terms</h3>
                        <p style="color:var(--ink-soft); margin:0;"><?= e($room['house_rules']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="booking-sidebar" id="visit-form">
                <div class="sidebar-price">
                    <?= e(format_inr($room['rent'] ?? 0)) ?> <span>/ month</span>
                </div>
                <div style="font-size:0.86rem; color:var(--muted); margin-top:2px;">
                    Refundable Security Deposit: <strong><?= e(format_inr($room['deposit'] ?? 0)) ?></strong>
                </div>

                <div class="owner-box">
                    <div><strong>Listed By:</strong> <?= e($room['owner_name'] ?? 'Verified Owner') ?></div>
                    <div><strong>Support Phone:</strong> <a href="tel:<?= e(preg_replace('/\s+/', '', (string) ($room['owner_phone'] ?? CONTACT_PHONE_RAW))) ?>" style="color:var(--accent); font-weight:700;"><?= e($room['owner_phone'] ?? CONTACT_PHONE_DISPLAY) ?></a></div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:20px;">
                    <a href="tel:<?= e(preg_replace('/\s+/', '', (string) ($room['owner_phone'] ?? CONTACT_PHONE_RAW))) ?>" class="btn btn-secondary btn-sm">📞 Call Now</a>
                    <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">💬 WhatsApp</a>
                </div>

                <hr style="border:none; border-top:1px solid var(--border); margin:16px 0;">

                <h3 style="font-size:1.1rem; margin-bottom:10px;">Book a Room Visit</h3>

                <?php if ($errors): ?>
                    <div class="alert alert-error">
                        <div>
                            <?php foreach ($errors as $err): ?>
                                <div>• <?= e($err) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="post" action="room.php?id=<?= urlencode($room['id']) ?>#visit-form" class="filter-stack">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="inq-name">Your Full Name *</label>
                        <input id="inq-name" type="text" name="name" required value="<?= e($form['name']) ?>" placeholder="e.g. Aditya Kumar">
                    </div>
                    <div class="field">
                        <label for="inq-phone">Phone / WhatsApp Number *</label>
                        <input id="inq-phone" type="tel" name="phone" required value="<?= e($form['phone']) ?>" placeholder="+91 98XXXXXXXX">
                    </div>
                    <div class="field">
                        <label for="inq-date">Preferred Move-in / Visit Date</label>
                        <input id="inq-date" type="date" name="move_in_date" value="<?= e($form['move_in_date']) ?>">
                    </div>
                    <div class="field">
                        <label for="inq-tenant">Who is Moving In?</label>
                        <select id="inq-tenant" name="tenant_type">
                            <?php foreach (TENANT_TYPES as $tt): ?>
                                <option value="<?= e($tt) ?>" <?= $form['tenant_type'] === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="inq-msg">Message / Questions</label>
                        <textarea id="inq-msg" name="message" rows="3"><?= e($form['message']) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Request Visit &amp; Callback</button>
                </form>
            </aside>
        </div>

        <?php if (!empty($related)): ?>
            <div style="margin-top:54px;">
                <div class="section-header">
                    <div>
                        <h2>More Available Stays in Varanasi</h2>
                        <p>Similar verified rooms and flats you might like.</p>
                    </div>
                    <a href="listings.php" class="btn btn-outline btn-sm">See All →</a>
                </div>
                <div class="rooms-grid">
                    <?php foreach ($related as $room): ?>
                        <?php require __DIR__ . '/includes/listing-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="lightbox" id="imageLightbox" aria-hidden="true">
    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close">&times;</button>
    <img id="lightboxImg" src="" alt="Enlarged room photo">
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
