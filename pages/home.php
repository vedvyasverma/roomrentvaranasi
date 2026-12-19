<?php
$featuredRooms = array_slice(filter_listings(['sort' => 'featured']), 0, 6);
$allListings = filter_listings([]);
$localityStats = get_locality_stats();
$localityThumbs = [];
foreach ($allListings as $lr) {
    $locName = $lr['locality'] ?? '';
    if ($locName !== '' && !isset($localityThumbs[$locName]) && !empty($lr['images'][0])) {
        $localityThumbs[$locName] = thumb_path($lr['images'][0]);
    }
}
$totalAvailable = count($allListings);
$minRentAll = $totalAvailable ? min(array_map(static fn($r) => (int) $r['rent'], $allListings)) : 3000;

$homeFaqs = [
    ['q' => 'What is the average flat and room rent in Varanasi?', 'a' => 'In north Varanasi areas like Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur and Chandmari, 1 BHK and 2 RK flats typically rent for ₹7,000 – ₹18,000 per month, 2 BHK flats ₹7,000 – ₹28,500 (most ₹11,000 – ₹18,000), 3 BHK flats ₹10,000 – ₹37,000 and 4 BHK or penthouse homes ₹35,000 – ₹55,000. Single rooms near BHU start around ₹3,500 – ₹8,000.'],
    ['q' => 'Which areas in Varanasi have the most 2 BHK and 3 BHK flats?', 'a' => 'Shivpur Bypass, Pandeypur, Meerapur Basahi, Pahadiya, Taktakpur, Bhojubeer, Chandmari and Central Jail Road (Kachahari) offer the widest selection of 1, 2 and 3 BHK flats with car parking, lifts and gated society amenities.'],
    ['q' => 'How much security deposit is taken for a flat or room in Banaras?', 'a' => 'Most owners in Banaras ask for one month\'s rent as a refundable security deposit, and some fully furnished apartments ask for one to two months\' rent. Always confirm the deposit and get a written rent agreement before moving in.'],
    ['q' => 'Can I see real photos of the flat before visiting?', 'a' => 'Yes. Every property listing on Room Rent Varanasi includes real photos, monthly rent, furnishing details and amenities. Call or WhatsApp us to confirm live availability and schedule a physical visit.'],
    ['q' => 'How do I list my flat or room for rent in Varanasi?', 'a' => 'Use the free "List Your Room" form, add photos, rent, locality and your contact number. After a quick check your property goes live so tenants can reach you directly.'],
];

$seo = [
    'title' => 'Room Rent Varanasi – Flats & Rooms for Rent in Banaras',
    'description' => 'Flats & rooms for rent in Varanasi from ' . format_inr($minRentAll) . '/month. Browse 1, 2, 3 & 4 BHK flats in Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur & Bhojubeer.',
    'canonical' => absolute_url('/'),
    'preload_image' => 'assets/images/varanasi-skyline-hero.svg',
    'schema' => [
        organization_schema(),
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => SITE_NAME,
            'url' => absolute_url('/'),
            'inLanguage' => 'en-IN',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => absolute_url('/rooms/') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
        item_list_schema($featuredRooms, 'Featured rooms for rent in Varanasi'),
        faq_schema($homeFaqs),
    ],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="hero hero-skyline">
    <div class="container hero-skyline-inner">
        <div class="hero-copy">
            <span class="hero-eyebrow"><span class="pulse-dot" aria-hidden="true"></span><span><span data-count="<?= (int) $totalAvailable ?>"><?= (int) $totalAvailable ?></span>+ verified flats &amp; rooms across Banaras from <?= e(format_inr($minRentAll)) ?>/mo</span></span>
            <h1>Flats &amp; Rooms for Rent in <span class="highlight">Varanasi</span></h1>
            <p class="hero-sub">
                Direct owner flats, apartments &amp; independent rooms across Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur, Bhojubeer, Sarnath &amp; Chandmari.
            </p>
        </div>

        <div class="search-box hero-search-pill">
            <div class="search-pill-mascot" aria-hidden="true">
                <svg viewBox="0 0 80 120" width="56" height="84" fill="none">
                    <path d="M52 14c-8.5 0-15.5 6.8-15.5 15.2 0 11 15.5 26.8 15.5 26.8s15.5-15.8 15.5-26.8C67.5 20.8 60.5 14 52 14Z" fill="#E7F6F8" stroke="#3CB7C6" stroke-width="2.5"/>
                    <circle cx="52" cy="29" r="5.5" fill="#FFEA00" stroke="#1E547A" stroke-width="2"/>
                    <circle cx="30" cy="40" r="8" fill="#1E293B"/>
                    <path d="M18 68c0-10 6-16 14-16s14 6 14 16v14H18V68Z" fill="#255B82"/>
                    <path d="M22 82l-8 24h10l6-18 8 18h10l-8-24H22Z" fill="#0F172A"/>
                    <rect x="33" y="56" width="14" height="9" rx="2" fill="#3CB7C6"/>
                </svg>
            </div>
            <form action="<?= e(url('/rooms/')) ?>" method="get" class="search-form-grid" role="search">
                <div class="field">
                    <label for="home-locality">Location</label>
                    <select id="home-locality" name="locality">
                        <option value="">All Varanasi</option>
                        <?php foreach (active_locality_pages() as $lp): ?>
                            <option value="<?= e($lp['name']) ?>"><?= e($lp['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="home-type">Property Type</label>
                    <select id="home-type" name="type">
                        <option value="">Any Type</option>
                        <?php foreach (PROPERTY_TYPES as $ptype): ?>
                            <option value="<?= e($ptype) ?>"><?= e($ptype) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="home-tenant">For Whom</label>
                    <select id="home-tenant" name="tenant">
                        <option value="">Select Preference</option>
                        <?php foreach (TENANT_TYPES as $tt): ?>
                            <?php if ($tt === 'All Tenants') continue; ?>
                            <option value="<?= e($tt) ?>"><?= e($tt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="home-budget">Max Budget</label>
                    <select id="home-budget" name="max_rent">
                        <option value="">No Limit</option>
                        <option value="5000">Up to ₹5,000</option>
                        <option value="8000">Up to ₹8,000</option>
                        <option value="12000">Up to ₹12,000</option>
                        <option value="18000">Up to ₹18,000</option>
                        <option value="25000">Up to ₹25,000</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary hero-search-btn"><?= icon('search') ?> Search</button>
            </form>
        </div>

        <div class="quick-pills quick-pills-centered">
            <span>Popular:</span>
            <a href="<?= e(landing_url('shivpur')) ?>">Shivpur</a>
            <a href="<?= e(landing_url('pandeypur')) ?>">Pandeypur</a>
            <a href="<?= e(landing_url('pahadiya')) ?>">Pahadiya</a>
            <a href="<?= e(landing_url('basahi')) ?>">Basahi</a>
            <a href="<?= e(landing_url('taktakpur')) ?>">Taktakpur</a>
            <a href="<?= e(landing_url('2bhk-flat')) ?>">2 BHK Flats</a>
            <a href="<?= e(landing_url('1bhk-flat')) ?>">1 BHK Flats</a>
        </div>
    </div>

    <div class="hero-skyline-art" aria-hidden="true">
        <img src="<?= e(asset_url('assets/images/varanasi-skyline-hero.svg')) ?>" width="1440" height="320" alt="" fetchpriority="high">
    </div>
</section>

<section class="locality-circles-strip" aria-label="Popular Varanasi localities">
    <div class="container">
        <div class="locality-circles-row">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <?php
                $st = $localityStats[$lp['name']] ?? ['count' => 0, 'min_rent' => null];
                $cThumb = $localityThumbs[$lp['name']] ?? 'assets/images/varanasi-room-rent-hero.jpg';
                ?>
                <a href="<?= e(landing_url($key)) ?>" class="locality-circle-item" data-reveal>
                    <span class="locality-circle-ring">
                        <img src="<?= e(asset_url($cThumb)) ?>"<?= img_dim_attrs($cThumb) ?> alt="<?= e($lp['name']) ?> flats" loading="lazy" decoding="async">
                    </span>
                    <strong><?= e($lp['name']) ?></strong>
                    <small><?= (int) $st['count'] ?> <?= $st['count'] === 1 ? 'listing' : 'listings' ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-reveal>
            <div>
                <h2 class="heading-with-badge"><span class="hot-key-badge" aria-hidden="true"><?= icon('key') ?></span> Trending &amp; Featured Flats in Varanasi</h2>
                <p>Verified rooms, apartments and independent houses with real photos, clear monthly rent and deposit.</p>
            </div>
            <a href="<?= e(url('/rooms/')) ?>" class="btn btn-outline">View all <?= (int) $totalAvailable ?> rooms →</a>
        </div>
        <div class="rooms-grid">
            <?php foreach ($featuredRooms as $room): ?>
                <?php require ROOT_DIR . '/includes/listing-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Room for Rent in Varanasi by Area</h2>
                <p>Pick your neighbourhood – each area page shows live rooms, typical rent, landmarks and local tips.</p>
            </div>
            <a href="<?= e(url('/varanasi-areas/')) ?>" class="btn btn-outline">Area &amp; Rent Guide →</a>
        </div>
        <div class="areas-grid areas-grid-4">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <?php $st = $localityStats[$lp['name']] ?? ['count' => 0, 'min_rent' => null]; ?>
                <a href="<?= e(landing_url($key)) ?>" class="area-card area-card-compact">
                    <span class="area-badge"><?= e($lp['badge']) ?></span>
                    <h3><?= e(str_starts_with($lp['slug'], 'flat-') ? 'Flat in ' . $lp['name'] : 'Room in ' . $lp['name']) ?></h3>
                    <div class="area-stats">
                        <span><?= (int) $st['count'] ?> <?= $st['count'] === 1 ? 'listing' : 'listings' ?></span>
                        <span><?= $st['min_rent'] ? 'From ' . e(format_inr($st['min_rent'])) : e($lp['avg_rent']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header" data-reveal>
            <div>
                <h2>Benefits of Renting &amp; Listing With Us</h2>
                <p>Transparent Banaras rentals designed for students, families, working professionals and property owners.</p>
            </div>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon" aria-hidden="true"><?= icon('home') ?></div>
                <div>
                    <h3>Free Owner Listing</h3>
                    <p>Post vacant rooms, 1 BHK, 2 BHK or 3 BHK flats online in 2 minutes with zero listing charge.</p>
                </div>
            </div>
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon benefit-icon-gold" aria-hidden="true"><?= icon('shield-check') ?></div>
                <div>
                    <h3>Verified Photos &amp; Rent</h3>
                    <p>Real property photos, exact colony landmarks, furnishing status and monthly deposit shown upfront.</p>
                </div>
            </div>
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon" aria-hidden="true"><?= icon('phone') ?></div>
                <div>
                    <h3>Direct Call &amp; WhatsApp</h3>
                    <p>Connect directly with the owner or local desk in one tap to confirm availability and book a visit.</p>
                </div>
            </div>
            <div class="benefit-card" data-reveal>
                <div class="benefit-icon benefit-icon-gold" aria-hidden="true"><?= icon('graduation-cap') ?></div>
                <div>
                    <h3>Student &amp; Family Shortlists</h3>
                    <p>Filter cleanly by north Varanasi colony, family/bachelor preference and monthly budget before stepping out.</p>
                </div>
            </div>
        </div>
        <div class="benefits-cta-wrap" data-reveal>
            <a href="<?= e(url('/post-property/')) ?>" class="btn btn-outline-accent btn-lg">Lease Your Property Now →</a>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header" data-reveal>
            <div>
                <h2>Find a Flat or Room by Your Need</h2>
                <p>Quick shortcuts to the most searched flat and room types in Varanasi.</p>
            </div>
        </div>
        <div class="intent-grid">
            <?php foreach (active_intent_pages() as $key => $ip): ?>
                <a href="<?= e(landing_url($key)) ?>" class="intent-card">
                    <span class="area-badge"><?= e($ip['badge']) ?></span>
                    <h3><?= e($ip['h1']) ?></h3>
                    <p><?= e($ip['card_summary']) ?></p>
                    <span class="intent-link">Explore →</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container content-narrow">
        <h2>Room Rent in Varanasi – Price Guide 2026</h2>
        <p>Rent in Varanasi depends mostly on distance from BHU, the main markets and the railway stations. Here is what tenants usually pay per month:</p>
        <div class="table-wrap">
            <table class="data-table rent-table">
                <thead><tr><th>Property Type</th><th>Typical Monthly Rent</th><th>Popular Areas</th></tr></thead>
                <tbody>
                    <tr><td>1 BHK / 2 RK Flat</td><td>₹7,000 – ₹18,000</td><td>Shivpur, Pandeypur, Bhojubeer, Chandmari, Jail Road</td></tr>
                    <tr><td>2 BHK Flat (Semi / Unfurnished)</td><td>₹7,000 – ₹18,000</td><td>Shivpur, Taktakpur, Basahi, Pandeypur, Sarnath</td></tr>
                    <tr><td>2 BHK Flat (Fully Furnished)</td><td>₹15,000 – ₹28,500</td><td>Shivpur Bypass, Basahi Chauraha, Chandmari, Jail Road</td></tr>
                    <tr><td>3 BHK Flat &amp; Independent House</td><td>₹10,000 – ₹37,000</td><td>Pahadiya, Shivpur, Ardali Bazar, Pandeypur, Bhojubeer</td></tr>
                    <tr><td>4 BHK Flat / Penthouse</td><td>₹35,000 – ₹55,000</td><td>Pahadiya (Rudra Apartment), Mahaveer Mandir</td></tr>
                </tbody>
            </table>
        </div>

        <h2 style="margin-top:34px;">Why Rent Your Room Through Room Rent Varanasi?</h2>
        <p>Finding a room for rent in Varanasi usually means walking lane to lane looking for "To-Let" boards or depending on brokers. Room Rent Varanasi puts verified rooms in one place – with real photos, monthly rent, security deposit, furnishing, house rules and the exact landmark – so you can shortlist from your phone and only visit rooms that fit your budget.</p>
        <p>Whether you are a BHU or Kashi Vidyapith student looking for a single room near campus, a working professional who needs a 1 BHK in Sigra or Cantt, or a family searching for a 2 BHK in Mahmoorganj or Ravindrapuri, you can filter by area, budget, furnishing and amenities like Wi-Fi, AC, attached bathroom or meals. Prefer Hindi? Read our <a href="<?= e(landing_url('hindi')) ?>">Varanasi me room rent guide</a>.</p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Latest Varanasi Rental Guides</h2>
                <p>Practical guides on rent budgets, north Varanasi areas, agreements, and moving checklists.</p>
            </div>
            <a href="<?= e(url('/blog/')) ?>" class="btn btn-outline">Read All 20 Guides →</a>
        </div>
        <div class="rooms-grid">
            <?php foreach (array_slice(blog_posts(), 0, 4) as $hp): ?>
                <?php $hc = $hp['cover_image'] ?? 'assets/images/varanasi-room-rent-hero.jpg'; $ht = thumb_path($hc); ?>
                <article class="room-card blog-card">
                    <a href="<?= e(blog_url($hp)) ?>" class="room-thumb" tabindex="-1" aria-hidden="true">
                        <img src="<?= e(asset_url($ht)) ?>"<?= img_dim_attrs($ht) ?> alt="<?= e($hp['cover_alt'] ?? $hp['title']) ?>" loading="lazy" decoding="async">
                        <div class="room-badges-top">
                            <span class="badge badge-type"><?= e($hp['category'] ?? 'Guide') ?></span>
                        </div>
                    </a>
                    <div class="room-body">
                        <div class="room-meta-row">
                            <span class="room-locality icon-row"><?= icon('clock') ?> <?= (int) blog_reading_minutes($hp) ?> min read</span>
                            <span class="room-furnish"><?= (int) blog_word_count($hp) ?> words</span>
                        </div>
                        <h3 class="room-title"><a href="<?= e(blog_url($hp)) ?>"><?= e($hp['title']) ?></a></h3>
                        <p class="blog-excerpt"><?= e($hp['excerpt'] ?? '') ?></p>
                        <div class="room-footer">
                            <span class="muted-sm"><?= e($hp['published_at'] ?? '') ?></span>
                            <a href="<?= e(blog_url($hp)) ?>" class="btn btn-outline btn-sm">Read Guide →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="cta-banner">
            <div>
                <h2>Have a Room or Flat for Rent in Varanasi?</h2>
                <p>List it free and get calls from genuine students, professionals and families.</p>
            </div>
            <div class="cta-actions">
                <a href="<?= e(url('/post-property/')) ?>" class="btn btn-primary btn-lg">+ List Your Room Free</a>
                <a href="<?= e(url('/contact/')) ?>" class="btn btn-outline btn-lg">Talk to Us</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container faq-split">
        <div class="faq-intro">
            <span class="area-badge">Quick Answers</span>
            <h2>Room Rent Varanasi – FAQs</h2>
            <p>Common questions about monthly flat rents, deposits, agreements, and visits across Varanasi.</p>
            <div class="faq-help-box">
                <strong>Still unsure which colony fits best?</strong>
                <span>Tell us your budget and move-in date for quick local guidance.</span>
                <a href="<?= e(url('/contact/')) ?>" class="btn btn-primary btn-sm" style="margin-top:10px;">Ask Our Desk →</a>
            </div>
        </div>

        <div class="faq-list">
            <?php foreach ($homeFaqs as $i => $faq): ?>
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

<?php require ROOT_DIR . '/includes/footer.php'; ?>
