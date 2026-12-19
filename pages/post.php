<?php
/** @var array $post */
$postUrl = blog_url($post);
$cover = $post['cover_image'] ?? 'assets/images/varanasi-room-rent-hero.jpg';
$toc = blog_toc($post);
$wordCount = blog_word_count($post);
$readMins = blog_reading_minutes($post);
$relatedPosts = blog_related_posts($post, 4);

$localityName = trim((string) ($post['locality'] ?? ''));
$locKey = $localityName !== '' ? locality_key($localityName) : null;
$localRooms = $localityName !== ''
    ? array_slice(filter_listings(['locality' => $localityName, 'sort' => 'featured']), 0, 4)
    : [];

$crumbs = [
    ['Home', '/'],
    ['Blog', '/blog/'],
    [$post['title'], '/blog/' . $post['slug'] . '/'],
];

$seo = [
    'title' => $post['meta_title'] ?? truncate_text($post['title'], 62),
    'description' => $post['meta_description'] ?? truncate_text($post['excerpt'] ?? '', 158),
    'canonical' => absolute_url('/blog/' . $post['slug'] . '/'),
    'og_type' => 'article',
    'og_image' => $cover,
    'preload_image' => $cover,
    'breadcrumbs' => $crumbs,
    'schema' => [blog_posting_schema($post)],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container content-narrow">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <div class="badge-row" style="margin-top:8px;">
            <span class="area-badge"><?= e($post['category'] ?? 'Guide') ?></span>
            <?php if ($locKey): ?>
                <a href="<?= e(landing_url($locKey)) ?>" class="area-badge" style="background:var(--teal-soft); color:#13533C;"><?= e($localityName) ?> Flats</a>
            <?php endif; ?>
        </div>
        <h1 style="font-size:clamp(1.7rem, 3.2vw, 2.4rem); margin-top:8px;"><?= e($post['title']) ?></h1>
        <div class="blog-meta-bar">
            <span class="icon-row"><?= icon('clock') ?> <?= (int) $readMins ?> min read</span>
            <span class="meta-dot" aria-hidden="true">•</span>
            <span><?= (int) $wordCount ?> words</span>
            <span class="meta-dot" aria-hidden="true">•</span>
            <span>Updated <?= e($post['updated_at'] ?? $post['published_at'] ?? '') ?></span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container landing-layout">
        <article class="landing-content blog-article">
            <figure class="blog-figure blog-cover">
                <img src="<?= e(asset_url($cover)) ?>"<?= img_dim_attrs($cover) ?> alt="<?= e($post['cover_alt'] ?? $post['title']) ?>" fetchpriority="high">
                <?php if (!empty($post['cover_caption'])): ?>
                    <figcaption><?= e($post['cover_caption']) ?></figcaption>
                <?php endif; ?>
            </figure>

            <?php if (!empty($post['excerpt'])): ?>
                <p class="blog-lead"><?= e($post['excerpt']) ?></p>
            <?php endif; ?>

            <?php if (count($toc) >= 3): ?>
                <nav class="blog-toc" aria-label="Table of contents">
                    <strong>In This Guide</strong>
                    <ol>
                        <?php foreach ($toc as $item): ?>
                            <li><a href="#<?= e($item['id']) ?>"><?= e($item['text']) ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>

            <?php foreach ($post['blocks'] ?? [] as $block): ?>
                <?php $type = $block['type'] ?? ''; ?>
                <?php if ($type === 'h2'): ?>
                    <h2 id="<?= e($block['id'] ?? sanitize_slug($block['text'] ?? '')) ?>"><?= e($block['text'] ?? '') ?></h2>
                <?php elseif ($type === 'p'): ?>
                    <p><?= render_blog_inline((string) ($block['text'] ?? '')) ?></p>
                <?php elseif ($type === 'ul'): ?>
                    <ul class="check-list" style="margin: 10px 0 18px;">
                        <?php foreach ($block['items'] ?? [] as $li): ?>
                            <li><?= render_blog_inline((string) $li) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php elseif ($type === 'img'): ?>
                    <?php $imgSrc = (string) ($block['src'] ?? ''); ?>
                    <figure class="blog-figure">
                        <img src="<?= e(asset_url($imgSrc)) ?>"<?= img_dim_attrs($imgSrc) ?> alt="<?= e($block['alt'] ?? $post['title']) ?>" loading="lazy" decoding="async">
                        <?php if (!empty($block['caption'])): ?>
                            <figcaption><?= e($block['caption']) ?></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php elseif ($type === 'callout'): ?>
                    <aside class="blog-callout">
                        <?php if (!empty($block['title'])): ?>
                            <strong><?= e($block['title']) ?></strong>
                        <?php endif; ?>
                        <p><?= render_blog_inline((string) ($block['text'] ?? '')) ?></p>
                    </aside>
                <?php endif; ?>
            <?php endforeach; ?>
        </article>

        <aside class="landing-aside">
            <div class="aside-card aside-cta">
                <h2 class="aside-title">Looking for a Flat or Room?</h2>
                <p>Share your Varanasi locality and budget — we will connect you directly for site visits.</p>
                <a href="<?= e(whatsapp_link('Namaste! Mujhe "' . $post['title'] . '" padhne ke baad Varanasi me flat/room chahiye.')) ?>" class="btn btn-whatsapp btn-block" target="_blank" rel="noopener nofollow"><?= icon('whatsapp') ?> WhatsApp Us</a>
                <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>" class="btn btn-secondary btn-block" style="margin-top:8px;"><?= icon('phone') ?> <?= e(CONTACT_PHONE_DISPLAY) ?></a>
            </div>

            <?php if ($locKey): ?>
                <div class="aside-card">
                    <h2 class="aside-title">Explore <?= e($localityName) ?> Flats</h2>
                    <p class="muted-sm" style="margin:0 0 12px;">See verified flats, rent ranges and nearby landmarks in <?= e($localityName) ?>.</p>
                    <a href="<?= e(landing_url($locKey)) ?>" class="btn btn-primary btn-block btn-sm">View <?= e($localityName) ?> Flats →</a>
                </div>
            <?php endif; ?>

            <div class="aside-card">
                <h2 class="aside-title">Browse Varanasi Areas</h2>
                <ul class="related-list">
                    <?php foreach (active_locality_pages() as $key => $lp): ?>
                        <li><a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat for Rent in ' . $lp['name'] : 'Room for Rent in ' . $lp['name']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="aside-card">
                <h2 class="aside-title">Browse by Property Type</h2>
                <ul class="related-list">
                    <?php foreach (active_intent_pages() as $key => $ip): ?>
                        <li><a href="<?= e(landing_url($key)) ?>"><?= e($ip['h1']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </div>
</section>

<?php if ($localRooms): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Available Flats &amp; Houses in <?= e($localityName) ?></h2>
                <p>Verified properties currently open for visit in <?= e($localityName) ?>, Varanasi.</p>
            </div>
            <a href="<?= e(locality_url($localityName)) ?>" class="btn btn-outline btn-sm">All in <?= e($localityName) ?> →</a>
        </div>
        <div class="rooms-grid">
            <?php foreach ($localRooms as $room): ?>
                <?php require ROOT_DIR . '/includes/listing-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($relatedPosts): ?>
<section class="section <?= $localRooms ? '' : 'section-alt' ?>">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>More Varanasi Rental Guides</h2>
                <p>Continue reading our local rent, locality and agreement guides.</p>
            </div>
            <a href="<?= e(url('/blog/')) ?>" class="btn btn-outline btn-sm">All 20 Guides →</a>
        </div>
        <div class="rooms-grid">
            <?php foreach ($relatedPosts as $rp): ?>
                <?php
                $coverRp = $rp['cover_image'] ?? 'assets/images/varanasi-room-rent-hero.jpg';
                $thumbRp = thumb_path($coverRp);
                ?>
                <article class="room-card blog-card">
                    <a href="<?= e(blog_url($rp)) ?>" class="room-thumb" tabindex="-1" aria-hidden="true">
                        <img src="<?= e(asset_url($thumbRp)) ?>"<?= img_dim_attrs($thumbRp) ?> alt="<?= e($rp['cover_alt'] ?? $rp['title']) ?>" loading="lazy" decoding="async">
                        <div class="room-badges-top">
                            <span class="badge badge-type"><?= e($rp['category'] ?? 'Guide') ?></span>
                        </div>
                    </a>
                    <div class="room-body">
                        <div class="room-meta-row">
                            <span class="room-locality icon-row"><?= icon('clock') ?> <?= (int) blog_reading_minutes($rp) ?> min read</span>
                            <span class="room-furnish"><?= (int) blog_word_count($rp) ?> words</span>
                        </div>
                        <h3 class="room-title"><a href="<?= e(blog_url($rp)) ?>"><?= e($rp['title']) ?></a></h3>
                        <p class="blog-excerpt"><?= e($rp['excerpt'] ?? '') ?></p>
                        <div class="room-footer">
                            <span class="muted-sm"><?= e($rp['published_at'] ?? '') ?></span>
                            <a href="<?= e(blog_url($rp)) ?>" class="btn btn-outline btn-sm">Read Guide →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
