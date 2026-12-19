<?php
/**
 * Shared property listing card partial. Expects $room array.
 * Optional: $headingTag ('h3' default)
 */
$cardUrl = room_url($room);
$images = $room['images'] ?? [];
$mainImg = $images[0] ?? 'assets/images/single-room-for-rent-varanasi.jpg';
$thumb = thumb_path($mainImg);
$tag = $headingTag ?? 'h3';
$altText = ($room['property_type'] ?? 'Room') . ' for rent in ' . ($room['locality'] ?? 'Varanasi') . ', Varanasi – ' . ($room['title'] ?? '');
$waMsg = 'Namaste! I am interested in "' . ($room['title'] ?? 'Room') . '" in ' . ($room['locality'] ?? 'Varanasi') . ' (' . format_inr($room['rent'] ?? 0) . '/month). Is it available for a visit? ' . absolute_url($cardUrl);
$amenities = $room['amenities'] ?? [];
$chips = array_slice($amenities, 0, 3);
if (empty($chips)) {
    if (!empty($room['independent'])) $chips[] = 'Independent';
    if (!empty($room['couple_friendly'])) $chips[] = 'Couple Friendly';
    if (!empty($room['floor'])) $chips[] = $room['floor'];
    if (empty($chips)) $chips[] = $room['tenant_type'] ?? 'Family';
}
?>
<article class="room-card" data-property-card data-type="<?= e($room['property_type'] ?? '') ?>" data-rent="<?= (int) ($room['rent'] ?? 0) ?>">
    <a href="<?= e($cardUrl) ?>" class="room-thumb" aria-label="View details of <?= e($room['title'] ?? 'property') ?>">
        <img src="<?= e(asset_url($thumb)) ?>"<?= img_dim_attrs($thumb) ?> alt="<?= e($altText) ?>" loading="lazy" decoding="async">
        <div class="room-badges-top">
            <?php if (!empty($room['verified'])): ?>
                <span class="badge badge-verified"><?= icon('check') ?> Verified</span>
            <?php endif; ?>
            <span class="badge badge-type"><?= e($room['property_type'] ?? 'Room') ?></span>
        </div>
        <span class="badge-tenant"><?= e($room['tenant_type'] ?? 'All Tenants') ?></span>
    </a>

    <div class="room-body">
        <div class="room-meta-row">
            <a class="room-locality icon-row" href="<?= e(locality_url((string) ($room['locality'] ?? ''))) ?>"><?= icon('map-pin') ?> <?= e($room['locality'] ?? 'Varanasi') ?></a>
            <?php if (!empty($room['furnishing']) && $room['furnishing'] !== 'Not Specified'): ?>
                <span class="room-furnish"><?= e($room['furnishing']) ?></span>
            <?php endif; ?>
        </div>

        <<?= $tag ?> class="room-title">
            <a href="<?= e($cardUrl) ?>"><?= e($room['title'] ?? '') ?></a>
        </<?= $tag ?>>

        <div class="room-landmark-row">
            <p class="room-landmark"><a href="<?= e($cardUrl) ?>" class="room-landmark-link"><?= e($room['landmark'] ?? '') ?></a></p>
            <a href="<?= e($cardUrl) ?>" class="room-detail-link">Details &rsaquo;</a>
        </div>

        <div class="room-amenities">
            <?php foreach ($chips as $am): ?>
                <span class="chip"><?= e($am) ?></span>
            <?php endforeach; ?>
            <?php if (count($amenities) > 3): ?>
                <span class="chip chip-more">+<?= count($amenities) - 3 ?> more</span>
            <?php endif; ?>
        </div>

        <div class="room-footer">
            <a href="<?= e($cardUrl) ?>" class="room-price">
                <div class="room-price-main">
                    <strong><?= e(format_inr($room['rent'] ?? 0)) ?></strong>
                    <span>/month</span>
                </div>
                <small><?= !empty($room['deposit']) ? 'Deposit: ' . e(format_inr($room['deposit'])) : 'Deposit: Ask owner' ?></small>
            </a>
            <div class="room-actions">
                <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>" class="btn btn-call btn-sm" aria-label="Call about <?= e($room['title'] ?? 'this room') ?>"><?= icon('phone') ?> Call</a>
                <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener nofollow" class="btn btn-wa-pill btn-sm" aria-label="WhatsApp about <?= e($room['title'] ?? 'this room') ?>"><?= icon('whatsapp') ?> WhatsApp</a>
            </div>
        </div>
    </div>
</article>
