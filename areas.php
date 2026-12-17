<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/storage.php';

$localityStats = get_locality_stats();
$pageTitle = 'Varanasi Area & Rent Guide — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>Varanasi Neighborhood &amp; Rent Guide</h1>
        <p>Compare average rents, BHU &amp; railway connectivity, and ideal tenant fit across Kashi's top residential areas.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="areas-grid" style="grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));">
            <?php foreach ($localityStats as $locName => $stat): ?>
                <?php $meta = $stat['meta']; ?>
                <div class="area-card" style="padding:24px;">
                    <div class="area-card-top">
                        <h2 style="font-size:1.35rem; margin:0;"><?= e($locName) ?></h2>
                        <span class="area-badge"><?= e($meta['badge']) ?></span>
                    </div>

                    <p style="margin-top:8px;"><?= e($meta['description']) ?></p>

                    <div style="background:var(--surface-alt); border-radius:10px; padding:12px 14px; font-size:0.86rem; display:grid; gap:6px; margin-top:6px;">
                        <div><strong>Typical Rent:</strong> <?= e($meta['avg_rent']) ?> / month</div>
                        <div><strong>Best For:</strong> <?= e($meta['best_for']) ?></div>
                        <div><strong>Key Landmarks:</strong> <?= e($meta['landmarks']) ?></div>
                    </div>

                    <div class="area-stats" style="align-items:center; margin-top:12px;">
                        <span><?= (int) $stat['count'] ?> Live <?= $stat['count'] === 1 ? 'Listing' : 'Listings' ?></span>
                        <a href="listings.php?locality=<?= urlencode($locName) ?>" class="btn btn-primary btn-sm">
                            Browse <?= e($locName) ?> →
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
