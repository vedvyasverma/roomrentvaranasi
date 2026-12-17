<?php
$localityStats = get_locality_stats();
$crumbs = [['Home', '/'], ['Varanasi Areas', '/varanasi-areas/']];
$seo = [
    'title' => 'Varanasi Area Guide – Room Rent by Locality (2026)',
    'description' => 'Compare flat & room rent across 23 Varanasi areas – Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur, Bhojubeer, Lanka, Sigra & more.',
    'canonical' => absolute_url('/varanasi-areas/'),
    'breadcrumbs' => $crumbs,
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>Varanasi Area Guide – Room Rent by Locality</h1>
        <p>Not sure where to stay in Varanasi? Compare typical rent, nearby landmarks and who each neighbourhood suits best – then open the area page to see live rooms.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="areas-grid areas-grid-guide">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <?php $st = $localityStats[$lp['name']] ?? ['count' => 0]; ?>
                <article class="area-card">
                    <div class="area-card-top">
                        <h2 class="area-title"><a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat for Rent in ' . $lp['name'] : 'Room for Rent in ' . $lp['name']) ?></a></h2>
                        <span class="area-badge"><?= e($lp['badge']) ?></span>
                    </div>
                    <p><?= e($lp['card_summary']) ?></p>
                    <div class="area-facts">
                        <div><strong>Typical rent:</strong> <?= e($lp['avg_rent']) ?> / month</div>
                        <div><strong>Best for:</strong> <?= e($lp['best_for']) ?></div>
                        <div><strong>Landmarks:</strong> <?= e(implode(', ', array_slice($lp['landmarks'] ?? [], 0, 3))) ?></div>
                    </div>
                    <div class="area-stats">
                        <span><?= (int) $st['count'] ?> live <?= $st['count'] === 1 ? 'listing' : 'listings' ?></span>
                        <a href="<?= e(landing_url($key)) ?>" class="btn btn-primary btn-sm">View <?= e($lp['name']) ?> →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
