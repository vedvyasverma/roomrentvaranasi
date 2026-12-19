<?php
$featuredRooms = array_slice(filter_listings(['sort' => 'featured']), 0, 6);
$allListings = filter_listings([]);
$localityStats = get_locality_stats();
$areaOutdoorPhotos = [
    'shivpur' => 'assets/images/areas/shivpur-society.jpg',
    'pandeypur' => 'assets/images/areas/pandeypur-avenue.jpg',
    'pahadiya' => 'assets/images/blog/varanasi-apartment-society.jpg',
    'basahi' => 'assets/images/areas/basahi-township.jpg',
    'taktakpur' => 'assets/images/blog/north-varanasi-colony-morning.jpg',
    'bhojubeer' => 'assets/images/blog/varanasi-apartment-balcony.jpg',
    'ardali-bazar' => 'assets/images/listings/3bhk-flat-lift-parking-ardali-bazar-varanasi.jpg',
    'chandmari' => 'assets/images/listings/2bhk-3bhk-flat-empire-estate-chandmari-varanasi.jpg',
    'kachahari' => 'assets/images/areas/kachahari-boulevard.jpg',
    'sarnath' => 'assets/images/areas/sarnath-stupa-garden.jpg',
];
$totalAvailable = count($allListings);
$minRentAll = $totalAvailable ? min(array_map(static fn($r) => (int) $r['rent'], $allListings)) : 3000;

$homeFaqs = [
    ['q' => 'What is the average flat and room rent in Varanasi?', 'a' => 'In north Varanasi areas like Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur and Chandmari, 1 BHK and 2 RK flats typically rent for ₹7,000 – ₹18,000 per month, 2 BHK flats ₹7,000 – ₹28,500 (most ₹11,000 – ₹18,000), 3 BHK flats ₹10,000 – ₹37,000 and 4 BHK or penthouse homes ₹35,000 – ₹55,000.'],
    ['q' => 'Which areas in Varanasi have the most 2 BHK and 3 BHK flats?', 'a' => 'Shivpur Bypass, Pandeypur, Meerapur Basahi, Pahadiya, Taktakpur, Bhojubeer, Chandmari and Central Jail Road (Kachahari) offer the widest selection of 1, 2 and 3 BHK flats with car parking, lifts and gated society amenities.'],
    ['q' => 'How much security deposit is taken for a flat or room in Banaras?', 'a' => 'Most owners in Banaras ask for one month\'s rent as a refundable security deposit, and some fully furnished apartments ask for one to two months\' rent. Always confirm the deposit and get a written rent agreement before moving in.'],
    ['q' => 'Can I see real photos of the flat before visiting?', 'a' => 'Yes. Every property listing on Room Rent Varanasi includes real photos, monthly rent, furnishing details and amenities. Call or WhatsApp ' . CONTACT_PHONE_DISPLAY . ' to confirm live availability and schedule a physical visit.'],
    ['q' => 'Are family and bachelor flats both available without middlemen confusion?', 'a' => 'Yes. Each property badge clearly mentions whether it is suited for Families, Working Professionals, Students, or All Tenants, along with direct call and WhatsApp buttons on every card.'],
    ['q' => 'How do I list my flat or room for rent in Varanasi for free?', 'a' => 'Use the free "Post Property" form at /post-property/, add up to 4 real photos, monthly rent, locality and your phone number. After a quick check your property goes live so genuine tenants can reach you directly.'],
];

$seo = [
    'title' => 'Room Rent Varanasi – Flat, House, Room & PG for Rent in Banaras',
    'description' => 'Verified flats, independent houses, rooms & PGs for rent in Varanasi from ' . format_inr($minRentAll) . '/mo in Shivpur, Pandeypur, Pahadiya, Basahi & more.',
    'canonical' => absolute_url('/'),
    'preload_image' => 'assets/images/varanasi-skyline-hero-real.jpg',
    'schema' => array_merge(homepage_portal_schemas($featuredRooms), [faq_schema($homeFaqs)]),
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="hero hero-skyline">
    <div class="container hero-skyline-inner">
        <div class="hero-copy">
            <h1>Flats, Houses &amp; Rooms for Rent in <span class="highlight">Varanasi</span></h1>
        </div>

        <div class="search-box hero-search-pill">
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
        <img src="<?= e(asset_url('assets/images/varanasi-skyline-hero-real.jpg')) ?>"<?= img_dim_attrs('assets/images/varanasi-skyline-hero-real.jpg') ?> alt="" fetchpriority="high">
    </div>
</section>

<section class="trust-strip trust-strip-royal" aria-label="Why Room Rent Varanasi">
    <div class="container trust-grid">
        <div class="trust-item">
            <div class="trust-icon trust-icon-navy" aria-hidden="true"><?= icon('shield-check') ?></div>
            <div><strong>100% Secure &amp; Verified</strong><span>Photos, rent &amp; landmarks checked</span></div>
        </div>
        <div class="trust-item">
            <div class="trust-icon trust-icon-navy" aria-hidden="true"><?= icon('users') ?></div>
            <div><strong>Trusted Across Banaras</strong><span><?= (int) $totalAvailable ?>+ verified flats &amp; houses</span></div>
        </div>
        <div class="trust-item">
            <div class="trust-icon trust-icon-navy" aria-hidden="true"><?= icon('headphones') ?></div>
            <div><strong>Direct Support</strong><span>Call &amp; WhatsApp Mon–Sun</span></div>
        </div>
        <div class="trust-item">
            <div class="trust-icon trust-icon-navy" aria-hidden="true"><?= icon('home') ?></div>
            <div><strong>Easy to Find Your Room</strong><span>Filter cleanly by colony &amp; budget</span></div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header section-bar-head">
            <div class="section-title-accent">
                <h2>Popular Areas in Varanasi</h2>
                <p>Explore live flats, houses and rooms across active Banaras neighborhoods.</p>
            </div>
            <a href="<?= e(url('/varanasi-areas/')) ?>" class="text-link">View All →</a>
        </div>
        <div class="area-photo-grid">
            <?php foreach (active_locality_pages() as $key => $lp): ?>
                <?php
                $st = $localityStats[$lp['name']] ?? ['count' => 0, 'min_rent' => null];
                $rawAreaPhoto = $areaOutdoorPhotos[$key] ?? 'assets/images/varanasi-room-rent-hero.jpg';
                $cThumb = thumb_path($rawAreaPhoto);
                ?>
                <a href="<?= e(landing_url($key)) ?>" class="area-photo-card">
                    <div class="area-photo-thumb">
                        <img src="<?= e(asset_url($cThumb)) ?>"<?= img_dim_attrs($cThumb) ?> alt="<?= e($lp['name']) ?> flats for rent" loading="lazy" decoding="async">
                    </div>
                    <div class="area-photo-foot">
                        <span class="area-photo-name icon-row"><?= icon('map-pin') ?> <?= e($lp['name']) ?></span>
                        <small><?= (int) $st['count'] ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header section-bar-head">
            <div class="section-title-accent">
                <h2>Latest Room Listings</h2>
                <p>Verified rooms, apartments and independent houses with real photos, clear monthly rent and deposit.</p>
            </div>
            <a href="<?= e(url('/rooms/')) ?>" class="text-link">View All <?= (int) $totalAvailable ?> Rooms →</a>
        </div>
        <div class="rooms-grid">
            <?php foreach ($featuredRooms as $room): ?>
                <?php require ROOT_DIR . '/includes/listing-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt section-tight">
    <div class="container">
        <div class="post-banner-royal">
            <div class="post-banner-left">
                <div class="post-banner-house" aria-hidden="true"><?= brand_logo_svg('dark') ?></div>
                <div class="post-banner-copy">
                    <h2>Post Your Property for <span class="text-gold">Free</span></h2>
                    <p>Reach thousands of families, professionals &amp; students looking for rooms in Varanasi</p>
                </div>
            </div>
            <div class="post-banner-action">
                <a href="<?= e(url('/post-property/')) ?>" class="btn btn-gold btn-lg">Post Property →</a>
            </div>
            <?php $ghatThumb = thumb_path('assets/images/blog/varanasi-ghats-sunrise.jpg'); ?>
            <div class="post-banner-skyline" aria-hidden="true">
                <img src="<?= e(asset_url($ghatThumb)) ?>"<?= img_dim_attrs($ghatThumb) ?> alt="" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header section-bar-head">
            <div class="section-title-accent">
                <h2>Why Tenants &amp; Owners Trust Us</h2>
                <p>Transparent Banaras rental help backed by direct communication and real Google reviews.</p>
            </div>
        </div>
        <div class="trust-cards-3">
            <div class="trust-feature-card">
                <div class="tf-head">
                    <span class="tf-avatar tf-avatar-blue" aria-hidden="true"><?= icon('shield-check') ?></span>
                    <div>
                        <strong>Verified Colony Photos</strong>
                        <span>Shivpur, Pandeypur, Pahadiya &amp; Basahi</span>
                    </div>
                </div>
                <p>Every property shows actual room photos, monthly rent, deposit terms and exact landmarks before you travel for a visit.</p>
            </div>

            <div class="trust-feature-card">
                <div class="tf-head">
                    <span class="tf-avatar tf-avatar-green" aria-hidden="true"><?= icon('phone') ?></span>
                    <div>
                        <strong>Direct Call &amp; WhatsApp</strong>
                        <span><?= e(CONTACT_PHONE_DISPLAY) ?> &middot; <?= e(OFFICE_HOURS) ?></span>
                    </div>
                </div>
                <p>Tap Call or WhatsApp directly from any listing card to confirm live room availability and schedule an inspection without delay.</p>
            </div>

            <div class="trust-feature-card">
                <div class="tf-head">
                    <span class="tf-avatar tf-avatar-gold" aria-hidden="true"><?= icon('star') ?></span>
                    <div>
                        <strong>Google Business Profile</strong>
                        <span>Rated by Varanasi tenants &amp; owners</span>
                    </div>
                </div>
                <p>Visited or rented a flat through us? Share your experience or check our Google Business updates directly on Google.</p>
                <?php if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== ''): ?>
                    <a href="<?= e(GMB_REVIEW_URL) ?>" target="_blank" rel="noopener nofollow" class="text-link tf-link">Open Google Business &amp; Review →</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header section-bar-head">
            <div class="section-title-accent">
                <h2>Find a Flat or Room by Your Need</h2>
                <p>Quick shortcuts to the most searched flat and room categories in Varanasi.</p>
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
    <div class="container">
        <div class="section-header section-bar-head">
            <div class="section-title-accent">
                <h2>Room Rent in Varanasi – Price Guide 2026</h2>
                <p>Monthly rent ranges across Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur, Bhojubeer, Sarnath &amp; Chandmari.</p>
            </div>
        </div>
        <div class="price-guide-split">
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

            <div class="aside-card price-why-card">
                <h3>Why Rent Through Room Rent Varanasi?</h3>
                <p>Skip walking lane to lane looking for To-Let boards. Compare real flat photos, monthly rent, security deposit, furnishing status and colony landmarks upfront on your phone before stepping out.</p>
                <ul class="check-list">
                    <li>Genuine 1–4 BHK flats, duplexes &amp; independent houses</li>
                    <li>Direct call &amp; WhatsApp support for site visits</li>
                    <li>Filter cleanly by locality, budget &amp; family preference</li>
                </ul>
                <p style="margin: 14px 0 0;">Prefer Hindi? Read our <a href="<?= e(landing_url('hindi')) ?>" class="text-link">Varanasi me room rent guide →</a></p>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header section-bar-head">
            <div class="section-title-accent">
                <h2>Latest Varanasi Rental Guides</h2>
                <p>Practical guides on rent budgets, north Varanasi areas, agreements, and moving checklists.</p>
            </div>
            <a href="<?= e(url('/blog/')) ?>" class="text-link">Read All 20 Guides →</a>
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

<section class="section">
    <div class="container faq-split">
        <div class="faq-intro">
            <div class="section-title-accent" style="margin-bottom: 12px;">
                <h2>Room Rent Varanasi – FAQs</h2>
            </div>
            <p>Common questions about monthly flat rents, deposits, agreements, and visits across Varanasi.</p>
            <div class="faq-help-box">
                <strong>Still unsure which colony fits best?</strong>
                <span>Tell us your budget and move-in date for quick local guidance.</span>
                <div class="cta-actions" style="margin-top:12px;">
                    <a href="<?= e(url('/contact/')) ?>" class="btn btn-primary btn-sm">Ask Our Desk →</a>
                    <?php if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== ''): ?>
                        <a href="<?= e(GMB_REVIEW_URL) ?>" target="_blank" rel="noopener nofollow" class="btn btn-google-review btn-sm"><?= icon('star') ?> Rate Us on Google</a>
                    <?php endif; ?>
                </div>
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

<section class="updates-strip" aria-label="Get latest room alerts">
    <div class="container updates-strip-inner">
        <div class="updates-copy">
            <div class="updates-icon" aria-hidden="true"><?= icon('mail') ?></div>
            <div>
                <strong>Get Latest Room Updates</strong>
                <span>Request fresh Varanasi flat alerts directly on WhatsApp or call</span>
            </div>
        </div>
        <form class="updates-form" action="<?= e(url('/rooms/')) ?>" method="get" data-wa-alerts-form data-wa-phone="<?= e(WHATSAPP_NUMBER) ?>">
            <label class="sr-only" for="alert-query">Preferred Varanasi area or budget</label>
            <input id="alert-query" type="text" name="q" placeholder="Enter area or budget (e.g. 2 BHK Shivpur)" autocomplete="off">
            <button type="submit" class="btn btn-gold btn-sm">Get Alerts</button>
        </form>
    </div>
    <div class="updates-skyline-bg" aria-hidden="true">
        <img src="<?= e(asset_url($ghatThumb)) ?>"<?= img_dim_attrs($ghatThumb) ?> alt="" loading="lazy" decoding="async">
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
