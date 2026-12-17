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
?>
<article class="room-card">
    <a href="<?= e($cardUrl) ?>" class="room-thumb" tabindex="-1" aria-hidden="true">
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

        <p class="room-landmark"><?= e($room['landmark'] ?? '') ?></p>

        <div class="room-amenities">
            <?php foreach (array_slice($room['amenities'] ?? [], 0, 4) as $am): ?>
                <span class="chip"><?= e($am) ?></span>
            <?php endforeach; ?>
            <?php if (count($room['amenities'] ?? []) > 4): ?>
                <span class="chip chip-more">+<?= count($room['amenities']) - 4 ?> more</span>
            <?php endif; ?>
        </div>

        <div class="room-footer">
            <div class="room-price">
                <strong><?= e(format_inr($room['rent'] ?? 0)) ?></strong>
                <span>/month</span>
                <small><?= !empty($room['deposit']) ? 'Deposit: ' . e(format_inr($room['deposit'])) : 'Deposit: Ask owner' ?></small>
            </div>
            <div class="room-actions">
                <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener nofollow" class="btn-icon-wa" title="WhatsApp about this room" aria-label="WhatsApp about this room"><?= icon('whatsapp') ?></a>
                <a href="<?= e($cardUrl) ?>" class="btn btn-outline btn-sm">View Details</a>
            </div>
        </div>
    </div>
</article>
