<?php
$catFilter = trim((string) ($_GET['category'] ?? ''));
$allPosts = blog_posts();
$categories = blog_categories();

if ($catFilter !== '') {
    $filtered = array_values(array_filter(
        $allPosts,
        static fn(array $p): bool => strcasecmp((string) ($p['category'] ?? ''), $catFilter) === 0
    ));
} else {
    $filtered = array_values($allPosts);
}

$total = count($filtered);
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$totalPages = max(1, (int) ceil($total / $perPage));
$page = min($page, $totalPages);
$posts = array_slice($filtered, ($page - 1) * $perPage, $perPage);

$crumbs = [['Home', '/'], ['Blog & Rental Guides', '/blog/']];
$seo = [
    'title' => 'Varanasi Room & Flat Rental Blog – Area Guides & Rent Tips',
    'description' => 'In-depth Varanasi home, flat and room rental guides: Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur, rent agreements, deposits & moving checklists.',
    'canonical' => absolute_url('/blog/'),
    'robots' => ($catFilter !== '' || $page > 1) ? 'noindex, follow' : 'index, follow, max-image-preview:large',
    'breadcrumbs' => $crumbs,
    'schema' => [
        [
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            'name' => SITE_NAME . ' Blog',
            'url' => absolute_url('/blog/'),
            'description' => 'Practical room, PG and flat rental guides for Varanasi.',
        ],
    ],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>Varanasi Home &amp; Room Rental Guides</h1>
        <p>Detailed local articles covering flat rents, colonies, connectivity, agreements, water &amp; electricity checks, and area comparisons across Varanasi.</p>
        <div class="blog-cat-pills">
            <a href="<?= e(url('/blog/')) ?>" class="<?= $catFilter === '' ? 'active' : '' ?>">All Guides (<?= count($allPosts) ?>)</a>
            <?php foreach ($categories as $catName => $cnt): ?>
                <a href="<?= e(url('/blog/?category=' . rawurlencode($catName))) ?>" class="<?= strcasecmp($catFilter, $catName) === 0 ? 'active' : '' ?>">
                    <?= e($catName) ?> (<?= (int) $cnt ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <h2>No articles in this category yet</h2>
                <p>Browse all Varanasi rental guides below.</p>
                <a href="<?= e(url('/blog/')) ?>" class="btn btn-primary">View All Guides</a>
            </div>
        <?php else: ?>
            <div class="rooms-grid">
                <?php foreach ($posts as $post): ?>
                    <?php
                    $cover = $post['cover_image'] ?? 'assets/images/varanasi-room-rent-hero.jpg';
                    $thumb = thumb_path($cover);
                    $postLink = blog_url($post);
                    $mins = blog_reading_minutes($post);
                    ?>
                    <article class="room-card blog-card">
                        <a href="<?= e($postLink) ?>" class="room-thumb" tabindex="-1" aria-hidden="true">
                            <img src="<?= e(asset_url($thumb)) ?>"<?= img_dim_attrs($thumb) ?> alt="<?= e($post['cover_alt'] ?? $post['title']) ?>" loading="lazy" decoding="async">
                            <div class="room-badges-top">
                                <span class="badge badge-type"><?= e($post['category'] ?? 'Guide') ?></span>
                            </div>
                        </a>
                        <div class="room-body">
                            <div class="room-meta-row">
                                <span class="room-locality icon-row"><?= icon('clock') ?> <?= (int) $mins ?> min read</span>
                                <span class="room-furnish"><?= e($post['published_at'] ?? '') ?></span>
                            </div>
                            <h2 class="room-title">
                                <a href="<?= e($postLink) ?>"><?= e($post['title']) ?></a>
                            </h2>
                            <p class="blog-excerpt"><?= e($post['excerpt'] ?? '') ?></p>
                            <div class="room-footer">
                                <span class="muted-sm"><?= (int) blog_word_count($post) ?> words</span>
                                <a href="<?= e($postLink) ?>" class="btn btn-outline btn-sm">Read Guide →</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="pagination" aria-label="Blog pagination">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php
                        $qp = [];
                        if ($catFilter !== '') $qp['category'] = $catFilter;
                        if ($p > 1) $qp['page'] = $p;
                        $pUrl = url('/blog/') . ($qp ? '?' . http_build_query($qp) : '');
                        ?>
                        <a href="<?= e($pUrl) ?>" class="btn btn-sm <?= $p === $page ? 'btn-primary' : 'btn-outline' ?>" <?= $p === $page ? 'aria-current="page"' : '' ?>><?= (int) $p ?></a>
                    <?php endfor; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
