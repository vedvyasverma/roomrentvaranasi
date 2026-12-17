<?php
http_response_code(404);
$seo = [
    'title' => 'Page Not Found – Room Rent Varanasi',
    'description' => 'The page you are looking for does not exist. Browse rooms for rent in Varanasi by area instead.',
    'robots' => 'noindex, follow',
];
require ROOT_DIR . '/includes/header.php';
?>
<section class="section">
    <div class="container content-narrow">
        <div class="empty-state">
            <h1>Page Not Found</h1>
            <p>This room may have been rented out or the link has changed. Try one of these instead:</p>
            <div class="cta-actions" style="justify-content:center; margin-bottom:22px;">
                <a href="<?= e(url('/rooms/')) ?>" class="btn btn-primary">All Rooms in Varanasi</a>
                <a href="<?= e(url('/varanasi-areas/')) ?>" class="btn btn-outline">Browse by Area</a>
            </div>
            <div class="link-cloud" style="justify-content:center;">
                <?php foreach (seo_locality_pages() as $key => $lp): ?>
                    <a href="<?= e(landing_url($key)) ?>">Room in <?= e($lp['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php require ROOT_DIR . '/includes/footer.php'; ?>
