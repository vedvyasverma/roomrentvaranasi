<?php
/** @var array $room */
$errors = [];
$form = [
    'name' => '',
    'phone' => '',
    'move_in_date' => date('Y-m-d', strtotime('+3 days')),
    'tenant_type' => $room['tenant_type'] ?? 'Students (Boys)',
    'message' => 'Namaste! I would like to schedule a visit for this room.',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security session expired. Please submit the form again.';
    } else {
        foreach (['name', 'phone', 'move_in_date', 'tenant_type', 'message'] as $f) {
            $form[$f] = trim((string) ($_POST[$f] ?? ''));
        }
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
            set_flash('success', 'Visit request submitted! The owner / our Varanasi desk will contact you shortly on ' . $form['phone'] . '.');
            redirect(room_url($room) . '#visit-form');
        }
    }
}

$images = $room['images'] ?: ['assets/images/single-room-for-rent-varanasi.jpg'];
$roomUrl = room_url($room);
$localityName = (string) ($room['locality'] ?? 'Varanasi');
$locKey = locality_key($localityName);
$waMsg = 'Namaste! Mujhe "' . ($room['title'] ?? '') . '" (' . $localityName . ', ' . format_inr($room['rent'] ?? 0) . '/mo) dekhna hai. Kab visit kar sakte hain? ' . absolute_url($roomUrl);

// Keep similar listings strictly at the same Varanasi locality
$related = array_values(array_filter(
    filter_listings(['locality' => $localityName]),
    static fn(array $r): bool => $r['id'] !== $room['id']
));
usort($related, static function (array $a, array $b) use ($room): int {
    $aSame = ($a['property_type'] ?? '') === ($room['property_type'] ?? '') ? 1 : 0;
    $bSame = ($b['property_type'] ?? '') === ($room['property_type'] ?? '') ? 1 : 0;
    return $bSame <=> $aSame;
});
$related = array_slice($related, 0, 4);

$crumbs = [['Home', '/']];
if ($locKey) {
    $crumbs[] = ['Room for Rent in ' . $localityName, '/' . seo_page($locKey)['slug'] . '/'];
} else {
    $crumbs[] = ['Rooms', '/rooms/'];
}
$crumbs[] = [$room['title'], '/room/' . $room['slug'] . '/'];

$metaDesc = truncate_text(
    ($room['property_type'] ?? 'Room') . ' for rent in ' . $localityName . ', Varanasi at ' . format_inr($room['rent'] ?? 0) . '/month. '
    . ($room['furnishing'] ?? '') . ', ' . ($room['tenant_type'] ?? '') . '. '
    . implode(', ', array_slice($room['amenities'] ?? [], 0, 4)) . '. ' . ($room['landmark'] ?? ''),
    158
);
$isAvailable = ($room['availability'] ?? 'Available') === 'Available';

$seo = [
    'title' => truncate_text($room['title'] . ' – ' . format_inr($room['rent'] ?? 0) . '/month', 68),
    'description' => $metaDesc,
    'canonical' => absolute_url('/room/' . $room['slug'] . '/'),
    'og_type' => 'article',
    'og_image' => $images[0],
    'robots' => $isAvailable ? 'index, follow, max-image-preview:large' : 'noindex, follow',
    'breadcrumbs' => $crumbs,
    'preload_image' => $images[0],
    'schema' => [room_schema($room)],
];
require ROOT_DIR . '/includes/header.php';
$headingTag = 'h3';
?>

<section class="section" style="padding-top: 26px;">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>

        <div class="detail-layout">
            <div>
                <div class="gallery-main" id="galleryMainBox" title="Click to enlarge">
                    <img id="galleryMainImg" src="<?= e(asset_url($images[0])) ?>"<?= img_dim_attrs($images[0]) ?> alt="<?= e($room['title'] . ' – ' . $room['property_type'] . ' for rent in ' . $localityName . ', Varanasi') ?>" fetchpriority="high">
                </div>

                <?php if (count($images) > 1): ?>
                    <div class="gallery-thumbs">
                        <?php foreach ($images as $idx => $imgPath): ?>
                            <?php $t = thumb_path($imgPath); ?>
                            <button type="button" class="gallery-thumb <?= $idx === 0 ? 'active' : '' ?>" data-gallery-thumb data-src="<?= e(asset_url($imgPath)) ?>" aria-label="Show photo <?= (int) ($idx + 1) ?>">
                                <img src="<?= e(asset_url($t)) ?>"<?= img_dim_attrs($t) ?> alt="<?= e($room['property_type'] . ' in ' . $localityName . ' Varanasi – photo ' . ($idx + 1)) ?>" loading="lazy" decoding="async">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="detail-card">
                    <div class="badge-row">
                        <?php if (!empty($room['verified'])): ?>
                            <span class="badge badge-verified"><?= icon('check') ?> Verified Listing</span>
                        <?php endif; ?>
                        <span class="badge badge-type"><?= e($room['property_type'] ?? 'Room') ?></span>
                        <span class="status-pill status-<?= strtolower((string) ($room['availability'] ?? 'available')) ?>"><?= e($room['availability'] ?? 'Available') ?></span>
                        <?php if (!empty($room['independent'])): ?><span class="status-pill status-contacted">Independent</span><?php endif; ?>
                        <?php if (!empty($room['couple_friendly'])): ?><span class="status-pill status-contacted">Couple Friendly</span><?php endif; ?>
                    </div>

                    <h1 class="room-h1"><?= e($room['title']) ?></h1>
                    <p class="room-address icon-row">
                        <?= icon('map-pin') ?> <a href="<?= e(locality_url($localityName)) ?>"><strong><?= e($localityName) ?>, Varanasi</strong></a> — <?= e($room['landmark'] ?? '') ?>
                    </p>

                    <div class="specs-grid">
                        <div class="spec-box"><small>Monthly Rent</small><strong><?= e(format_inr($room['rent'] ?? 0)) ?>/mo</strong></div>
                        <div class="spec-box"><small>Security Deposit</small><strong><?= !empty($room['deposit']) ? e(format_inr($room['deposit'])) : 'Ask owner' ?></strong></div>
                        <div class="spec-box"><small>Preferred Tenants</small><strong><?= e($room['tenant_type'] ?? 'All Tenants') ?></strong></div>
                        <div class="spec-box"><small>Furnishing</small><strong><?= e($room['furnishing'] ?? 'Not Specified') ?></strong></div>
                        <div class="spec-box"><small>Floor &amp; Size</small><strong><?= ($room['floor'] ?? '') !== '' ? e($room['floor']) : 'Ask owner' ?><?= !empty($room['area_sqft']) ? ' · ' . (int) $room['area_sqft'] . ' sq.ft' : '' ?></strong></div>
                        <div class="spec-box"><small>Minimum Stay</small><strong><?= ($room['min_stay'] ?? '') !== '' ? e($room['min_stay']) : 'Standard lease' ?></strong></div>
                    </div>

                    <h2>About This <?= e($room['property_type'] ?? 'Room') ?> in <?= e($localityName) ?></h2>
                    <p class="pre-line"><?= e($room['description'] ?? '') ?></p>

                    <?php if (!empty($room['amenities'])): ?>
                        <h2>Amenities</h2>
                        <ul class="amenities-full">
                            <?php foreach ($room['amenities'] as $am): ?>
                                <li class="amenity-item icon-row"><?= icon('check') ?> <?= e($am) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if (!empty($room['house_rules'])): ?>
                        <h2>House Rules &amp; Terms</h2>
                        <p><?= e($room['house_rules']) ?></p>
                    <?php endif; ?>

                    <?php if ($locKey && ($lp = seo_page($locKey))): ?>
                        <h2>Living in <?= e($localityName) ?>, Varanasi</h2>
                        <p><?= e($lp['card_summary']) ?> <a href="<?= e(landing_url($locKey)) ?>">See all rooms for rent in <?= e($localityName) ?> →</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="booking-sidebar" id="visit-form">
                <div class="sidebar-price"><?= e(format_inr($room['rent'] ?? 0)) ?> <span>/ month</span></div>
                <div class="sidebar-sub">Security deposit: <strong><?= !empty($room['deposit']) ? e(format_inr($room['deposit'])) : 'Ask owner' ?></strong></div>

                <div class="owner-box">
                    <div><strong>Listed by:</strong> <?= e($room['owner_name'] ?? 'Verified Owner') ?></div>
                    <div><strong>Phone:</strong> <a href="<?= e(tel_link((string) ($room['owner_phone'] ?? CONTACT_PHONE_RAW))) ?>"><?= e($room['owner_phone'] ?? CONTACT_PHONE_DISPLAY) ?></a></div>
                </div>

                <div class="two-btn">
                    <a href="<?= e(tel_link((string) ($room['owner_phone'] ?? CONTACT_PHONE_RAW))) ?>" class="btn btn-secondary btn-sm"><?= icon('phone') ?> Call Now</a>
                    <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener nofollow" class="btn btn-whatsapp btn-sm"><?= icon('whatsapp') ?> WhatsApp</a>
                </div>

                <hr class="divider">
                <h2 class="aside-title">Book a Room Visit</h2>

                <?php if ($errors): ?>
                    <div class="alert alert-error"><div><?php foreach ($errors as $err): ?><div>• <?= e($err) ?></div><?php endforeach; ?></div></div>
                <?php endif; ?>

                <form method="post" action="<?= e($roomUrl) ?>#visit-form" class="filter-stack">
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="inq-name">Your Full Name *</label>
                        <input id="inq-name" type="text" name="name" required value="<?= e($form['name']) ?>" placeholder="e.g. Aditya Kumar" autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="inq-phone">Phone / WhatsApp *</label>
                        <input id="inq-phone" type="tel" name="phone" required value="<?= e($form['phone']) ?>" placeholder="+91 98XXXXXXXX" autocomplete="tel">
                    </div>
                    <div class="field">
                        <label for="inq-date">Preferred Visit / Move-in Date</label>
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
                        <label for="inq-msg">Message</label>
                        <textarea id="inq-msg" name="message" rows="3"><?= e($form['message']) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Request Visit &amp; Callback</button>
                </form>
            </aside>
        </div>

        <?php if ($related): ?>
            <div style="margin-top:54px;">
                <div class="section-header">
                    <div>
                        <h2>More Flats &amp; Houses in <?= e($localityName) ?></h2>
                        <p>Verified options located in <?= e($localityName) ?>, Varanasi.</p>
                    </div>
                    <a href="<?= e(locality_url($localityName)) ?>" class="btn btn-outline btn-sm">All in <?= e($localityName) ?> →</a>
                </div>
                <div class="rooms-grid">
                    <?php $current = $room; foreach ($related as $room): ?>
                        <?php require ROOT_DIR . '/includes/listing-card.php'; ?>
                    <?php endforeach; $room = $current; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="lightbox" id="imageLightbox" aria-hidden="true">
    <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close">&times;</button>
    <img id="lightboxImg" src="data:image/gif;base64,R0lGODlhAQABAAAAACw=" alt="Enlarged room photo">
</div>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
