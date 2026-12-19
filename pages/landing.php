<?php
/** @var array $landing */
$page = $landing;
$rooms = listings_for_page($page);
$roomIds = array_column($rooms, 'id');
$showRooms = array_slice($rooms, 0, 18);
$isLocality = ($page['type'] ?? '') === 'locality';
// Show ONLY properties at that location on locality pages; never mix other areas in.
$nearbyRooms = (!$isLocality && count($rooms) < 4) ? nearby_listings($page, $roomIds, 4 - count($rooms)) : [];
$isHindi = ($page['key'] ?? '') === 'hindi';
$liveCount = count($rooms);
$minRent = $liveCount ? min(array_column($rooms, 'rent')) : null;
$heroImg = $showRooms[0]['images'][0] ?? 'assets/images/varanasi-room-rent-hero.jpg';

$crumbs = $isLocality
    ? [['Home', '/'], ['Varanasi Areas', '/varanasi-areas/'], ['Room for Rent in ' . $page['name'], '/' . $page['slug'] . '/']]
    : [['Home', '/'], ['Rooms', '/rooms/'], [$page['h1'], '/' . $page['slug'] . '/']];

$browseUrl = $isLocality ? url('/rooms/?locality=' . rawurlencode($page['name'])) : url('/rooms/');

$seo = [
    'title' => $page['title'],
    'description' => $page['meta_description'],
    'canonical' => absolute_url('/' . $page['slug'] . '/'),
    'og_image' => $heroImg,
    'breadcrumbs' => $crumbs,
    'schema' => array_values(array_filter([
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $page['h1'],
            'url' => absolute_url('/' . $page['slug'] . '/'),
            'description' => $page['meta_description'],
            'inLanguage' => $isHindi ? 'hi-Latn' : 'en-IN',
            'isPartOf' => ['@type' => 'WebSite', 'name' => SITE_NAME, 'url' => absolute_url('/')],
            'about' => [
                '@type' => 'Place',
                'name' => $isLocality ? $page['name'] . ', Varanasi' : 'Varanasi',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Varanasi',
                    'addressRegion' => 'Uttar Pradesh',
                    'addressCountry' => 'IN',
                ],
            ],
        ],
        $showRooms ? item_list_schema($showRooms, $page['h1']) : null,
        !empty($page['faqs']) ? faq_schema($page['faqs']) : null,
    ])),
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner landing-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <div class="landing-head">
            <div>
                <span class="area-badge"><?= e($page['badge']) ?></span>
                <h1><?= e($page['h1']) ?></h1>
                <p class="landing-lead"><?= e($page['intro'][0] ?? '') ?></p>
            </div>
            <div class="landing-stats">
                <div class="stat-pill"><strong><?= (int) $liveCount ?></strong><span><?= $isHindi ? 'room available' : ($liveCount === 1 ? 'room available' : 'rooms available') ?></span></div>
                <div class="stat-pill"><strong><?= $minRent ? e(format_inr($minRent)) : e($page['avg_rent']) ?></strong><span><?= $minRent ? ($isHindi ? 'se shuru /month' : 'starting /month') : ($isHindi ? 'typical kiraya' : 'typical rent') ?></span></div>
                <div class="stat-pill stat-pill-wide"><strong><?= $isHindi ? 'Kiske liye' : 'Best for' ?></strong><span><?= e($page['best_for']) ?></span></div>
            </div>
        </div>
    </div>
</section>

<section class="section section-tight">
    <div class="container">
        <div class="section-header">
            <div>
                <h2><?= $isHindi ? 'Available Rooms – Abhi Kiraye Par' : e(($liveCount ? 'Available ' : '') . ($isLocality ? 'Rooms for Rent in ' . $page['name'] . ', Varanasi' : $page['h1'])) ?></h2>
                <p><?= $liveCount
                        ? ($isHindi ? 'Photos, kiraya aur deposit dekhkar seedha owner se baat karein.' : 'Photos, rent and deposit shown upfront – contact the owner directly.')
                        : ($isHindi ? 'Abhi is category me koi room live nahi hai – neeche nearby options dekhein ya WhatsApp karein.' : 'No live listing here right now – see nearby options below or tell us your requirement.') ?></p>
            </div>
            <a href="<?= e($browseUrl) ?>" class="btn btn-outline btn-sm"><?= $isHindi ? 'Sabhi rooms dekhein →' : 'Filter all rooms →' ?></a>
        </div>

        <?php if ($showRooms): ?>
            <?php
            $typeCounts = [];
            foreach ($showRooms as $sr) {
                $pt = (string) ($sr['property_type'] ?? 'Flat');
                $typeCounts[$pt] = ($typeCounts[$pt] ?? 0) + 1;
            }
            ?>
            <?php if (count($showRooms) > 1): ?>
                <div class="quick-filter-bar" data-quick-filter>
                    <div class="qf-pills" role="group" aria-label="Filter by property type">
                        <button type="button" class="qf-pill active" data-filter-type="all">All (<?= count($showRooms) ?>)</button>
                        <?php if (count($typeCounts) > 1): ?>
                            <?php foreach ($typeCounts as $ptName => $ptCount): ?>
                                <button type="button" class="qf-pill" data-filter-type="<?= e($ptName) ?>"><?= e($ptName) ?> (<?= (int) $ptCount ?>)</button>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="qf-sort">
                        <label for="qf-sort-select" class="muted-sm">Sort:</label>
                        <select id="qf-sort-select" data-sort-select>
                            <option value="default">Featured</option>
                            <option value="rent_asc">Rent: Low to High</option>
                            <option value="rent_desc">Rent: High to Low</option>
                        </select>
                    </div>
                </div>
            <?php endif; ?>
            <div class="rooms-grid" data-filter-grid>
                <?php foreach ($showRooms as $room): ?>
                    <?php require ROOT_DIR . '/includes/listing-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3><?= $isHindi ? 'Aapki requirement batayein' : 'Tell us what you need' ?></h3>
                <p><?= $isHindi ? 'Hum aapke budget aur area ke hisaab se rooms WhatsApp par bhej denge.' : 'We will share matching rooms for your budget on WhatsApp.' ?></p>
                <div class="cta-actions" style="justify-content:center;">
                    <a href="<?= e(url('/contact/')) ?>" class="btn btn-primary">Request a Room</a>
                    <a href="<?= e(whatsapp_link('Namaste! Mujhe ' . ($isLocality ? $page['name'] . ', ' : '') . 'Varanasi me room chahiye.')) ?>" class="btn btn-whatsapp" target="_blank" rel="noopener nofollow"><?= icon('whatsapp') ?> WhatsApp</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($nearbyRooms): ?>
            <h2 class="sub-heading"><?= $isHindi ? 'Paas ke areas me rooms' : 'Rooms in Nearby Areas' ?></h2>
            <div class="rooms-grid">
                <?php foreach ($nearbyRooms as $room): ?>
                    <?php require ROOT_DIR . '/includes/listing-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="container landing-layout">
        <article class="landing-content">
            <?php foreach (array_slice($page['intro'] ?? [], 1) as $para): ?>
                <p><?= e($para) ?></p>
            <?php endforeach; ?>

            <?php if (!empty($page['rent_table'])): ?>
                <h2><?= $isHindi ? 'Varanasi Me Room Ka Kiraya (2026)' : e(($isLocality ? 'Room Rent in ' . $page['name'] . ', Varanasi' : $page['name'] . ' Rent in Varanasi') . ' – 2026 Price Guide') ?></h2>
                <div class="table-wrap">
                    <table class="data-table rent-table">
                        <thead>
                            <tr>
                                <th><?= $isHindi ? 'Type' : 'Property Type' ?></th>
                                <th><?= $isHindi ? 'Monthly Kiraya' : 'Typical Monthly Rent' ?></th>
                                <th><?= $isHindi ? 'Note' : 'Notes' ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($page['rent_table'] as $row): ?>
                                <tr>
                                    <td><?= e($row[0] ?? '') ?></td>
                                    <td><strong><?= e($row[1] ?? '') ?></strong></td>
                                    <td><?= e($row[2] ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php foreach ($page['sections'] ?? [] as $section): ?>
                <h2><?= e($section['heading']) ?></h2>
                <p><?= e($section['body']) ?></p>
            <?php endforeach; ?>

            <?php if (!empty($page['highlights'])): ?>
                <h2><?= $isHindi ? 'Kyun Chunein' : e('Why Choose ' . ($isLocality ? $page['name'] : 'These Rooms')) ?></h2>
                <ul class="check-list">
                    <?php foreach ($page['highlights'] as $hl): ?>
                        <li><?= e($hl) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if (!empty($page['connectivity'])): ?>
                <h2><?= $isHindi ? 'Connectivity Aur Doori' : e(($isLocality ? 'Connectivity from ' . $page['name'] : 'Getting Around')) ?></h2>
                <p><?= e($page['connectivity']) ?></p>
            <?php endif; ?>
        </article>

        <aside class="landing-aside">
            <?php if (!empty($page['landmarks'])): ?>
                <div class="aside-card">
                    <h2 class="aside-title"><?= $isHindi ? 'Pramukh Landmarks' : 'Nearby Landmarks' ?></h2>
                    <ul class="landmark-list">
                        <?php foreach ($page['landmarks'] as $lm): ?>
                            <li class="icon-row"><?= icon('map-pin') ?> <span><?= e($lm) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="aside-card aside-cta">
                <h2 class="aside-title"><?= $isHindi ? 'Room chahiye?' : 'Need help finding a room?' ?></h2>
                <p><?= $isHindi ? 'Budget aur area batayein – hum options bhej denge.' : 'Share your budget and move-in date – we will send matching rooms.' ?></p>
                <a href="<?= e(whatsapp_link('Namaste! Mujhe ' . ($isLocality ? $page['name'] . ', ' : '') . 'Varanasi me room chahiye. Budget: ')) ?>" class="btn btn-whatsapp btn-block" target="_blank" rel="noopener nofollow"><?= icon('whatsapp') ?> WhatsApp Us</a>
                <a href="<?= e(tel_link(CONTACT_PHONE_RAW)) ?>" class="btn btn-secondary btn-block" style="margin-top:8px;"><?= icon('phone') ?> <?= e(CONTACT_PHONE_DISPLAY) ?></a>
            </div>

            <?php if (!empty($page['nearby'])): ?>
                <div class="aside-card">
                    <h2 class="aside-title"><?= $isHindi ? 'Related Searches' : 'Explore Nearby' ?></h2>
                    <ul class="related-list">
                        <?php foreach ($page['nearby'] as $nk): ?>
                            <?php if ($np = seo_page($nk)): ?>
                                <li><a href="<?= e(landing_url($nk)) ?>"><?= e(($np['type'] ?? '') === 'locality' ? (str_starts_with($np['slug'], 'flat-') ? 'Flat for Rent in ' . $np['name'] : 'Room for Rent in ' . $np['name']) : $np['h1']) ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php $locGuides = $isLocality ? blog_posts_for_locality($page['name'], 3) : array_slice(blog_posts(), 0, 3); ?>
            <?php if ($locGuides): ?>
                <div class="aside-card">
                    <h2 class="aside-title"><?= $isHindi ? 'Useful Rental Guides' : 'Helpful Rental Guides' ?></h2>
                    <ul class="related-list">
                        <?php foreach ($locGuides as $lg): ?>
                            <li><a href="<?= e(blog_url($lg)) ?>"><?= e($lg['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</section>

<?php if (!empty($page['faqs'])): ?>
<section class="section">
    <div class="container faq-split">
        <div class="faq-intro">
            <span class="area-badge"><?= $isHindi ? 'FAQ' : 'Quick Answers' ?></span>
            <h2><?= $isHindi ? 'Aksar Pooche Jaane Wale Sawal' : e('FAQs – ' . ($isLocality ? $page['name'] . ', Varanasi' : $page['name'])) ?></h2>
            <p><?= $isHindi ? 'Kiraya, deposit aur agreement se jude zaroori sawal.' : 'Common questions on rent, deposit, connectivity, and society rules.' ?></p>
            <div class="faq-help-box">
                <strong><?= $isHindi ? 'Direct help chahiye?' : 'Need personalised suggestions?' ?></strong>
                <span><?= $isHindi ? 'Apna budget aur move-in date WhatsApp karein.' : 'Share your budget and move-in date for quick local options.' ?></span>
                <a href="<?= e(whatsapp_link('Namaste! Mujhe ' . ($isLocality ? $page['name'] . ', ' : '') . 'Varanasi me flat/room chahiye.')) ?>" class="btn btn-whatsapp btn-sm" target="_blank" rel="noopener nofollow" style="margin-top:10px;"><?= icon('whatsapp') ?> WhatsApp Help</a>
            </div>
        </div>
        <div class="faq-list">
            <?php foreach ($page['faqs'] as $i => $faq): ?>
                <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
                    <button type="button" class="faq-btn" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                        <span><?= e($faq['q']) ?></span>
                        <span class="faq-sign" aria-hidden="true"><?= icon('chevron-down') ?></span>
                    </button>
                    <div class="faq-panel"><p><?= e($faq['a']) ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-alt">
    <div class="container">
        <h2 class="sub-heading" style="margin-top:0;"><?= $isHindi ? 'Varanasi Ke Doosre Areas Me Room' : 'Explore Other Areas &amp; Flat Types in Varanasi' ?></h2>
        <div class="link-cloud">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <?php if ($key === ($page['key'] ?? '')) continue; ?>
                <a href="<?= e(landing_url($key)) ?>"><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat in ' . $lp['name'] : 'Room in ' . $lp['name']) ?></a>
            <?php endforeach; ?>
            <?php foreach (active_intent_pages() as $key => $ip): ?>
                <?php if ($key === ($page['key'] ?? '')) continue; ?>
                <a href="<?= e(landing_url($key)) ?>"><?= e($ip['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
