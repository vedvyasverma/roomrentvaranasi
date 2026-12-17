<?php
/**
 * Shared property listing card partial. Expects $room array.
 */
$roomId = (string) ($room['id'] ?? '');
$images = $room['images'] ?? [];
$thumb = $images[0] ?? 'assets/images/room-bhu-lanka.jpg';
$detailUrl = base_prefix() . 'room.php?id=' . urlencode($roomId);
$waMsg = 'Namaste! I am interested in "' . ($room['title'] ?? 'Room') . '" in ' . ($room['locality'] ?? 'Varanasi') . ' (' . format_inr($room['rent'] ?? 0) . '/month). Is it available for a visit?';
?>
<article class="room-card">
    <a href="<?= e($detailUrl) ?>" class="room-thumb">
        <img src="<?= e(asset_url($thumb)) ?>" alt="<?= e($room['title'] ?? 'Room in Varanasi') ?>" loading="lazy">
        <div class="room-badges-top">
            <?php if (!empty($room['verified'])): ?>
                <span class="badge badge-verified">✓ Verified</span>
            <?php endif; ?>
            <span class="badge badge-type"><?= e($room['property_type'] ?? 'Room') ?></span>
        </div>
        <span class="badge-tenant"><?= e($room['tenant_type'] ?? 'All Tenants') ?></span>
    </a>

    <div class="room-body">
        <div class="room-meta-row">
            <span class="room-locality">📍 <?= e($room['locality'] ?? 'Varanasi') ?></span>
            <span class="room-furnish"><?= e($room['furnishing'] ?? 'Semi-Furnished') ?></span>
        </div>

        <h3 class="room-title">
            <a href="<?= e($detailUrl) ?>"><?= e($room['title'] ?? '') ?></a>
        </h3>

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
                <small>Deposit: <?= e(format_inr($room['deposit'] ?? 0)) ?></small>
            </div>
            <div class="room-actions">
                <a href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener" class="btn-icon-wa" title="WhatsApp Owner">💬</a>
                <a href="<?= e($detailUrl) ?>" class="btn btn-outline btn-sm">Details →</a>
            </div>
        </div>
    </div>
</article>
