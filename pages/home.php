<?php
$featuredRooms = array_slice(filter_listings(['sort' => 'featured']), 0, 6);
$localityStats = get_locality_stats();
$totalAvailable = count(filter_listings([]));
$minRentAll = $totalAvailable ? min(array_map(static fn($r) => (int) $r['rent'], filter_listings([]))) : 3000;

$homeFaqs = [
    ['q' => 'What is the average room rent in Varanasi?', 'a' => 'A single room in Varanasi usually costs around ₹3,000 – ₹9,000 per month depending on the area and furnishing. PGs with meals typically cost ₹5,500 – ₹9,500, a 1 BHK flat ₹7,000 – ₹15,000 and a 2 BHK flat ₹10,000 – ₹22,000. Areas near BHU and Sigra are a little costlier; Sarnath, Pandeypur and Ramnagar are cheaper.'],
    ['q' => 'Which area is best to take a room on rent in Varanasi?', 'a' => 'For BHU students, Lanka, Sunderpur, Durgakund and Assi are the most convenient. Working professionals often prefer Sigra, Mahmoorganj, Cantt and Nadesar for office and station access, while families like Ravindrapuri, Mahmoorganj and Sarnath for quieter colonies.'],
    ['q' => 'How much security deposit is taken for a room in Banaras?', 'a' => 'Most owners in Banaras ask for one month\'s rent as a refundable security deposit for single rooms. PGs often take a fixed ₹2,000 – ₹5,000, and family flats may ask for one to two months\' rent. Always get a written receipt and rent agreement.'],
    ['q' => 'Can I see room photos before visiting?', 'a' => 'Yes. Every listing on Room Rent Varanasi shows real room photos, rent, deposit, furnishing and amenities. You can then book a visit or message on WhatsApp to confirm availability before going to see the room.'],
    ['q' => 'How do I list my room for rent in Varanasi?', 'a' => 'Use the free "List Your Room" form, add photos, rent, locality and your contact number. After a quick check your room is published and tenants can contact you directly.'],
];

$seo = [
    'title' => 'Room Rent Varanasi – Room for Rent in Varanasi & Banaras',
    'description' => 'Room rent in Varanasi from ' . format_inr($minRentAll) . '/month. Verified single rooms, PGs & flats for rent near BHU, Lanka, Durgakund, Sigra & Pandeypur with real photos.',
    'canonical' => absolute_url('/'),
    'preload_image' => 'assets/images/varanasi-room-rent-hero.jpg',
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

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-eyebrow">✨ <?= (int) $totalAvailable ?> verified rooms &amp; flats available now</span>
            <h1>Room Rent in Varanasi – <span class="highlight">Verified Rooms for Rent</span> in Banaras</h1>
            <p class="hero-sub">
                Looking for a room for rent in Varanasi? Browse real photos, rent and deposit of single rooms, PGs, studios and flats near BHU, Lanka, Durgakund, Sigra, Mahmoorganj and Pandeypur – and contact the owner directly.
            </p>

            <div class="search-box">
                <form action="<?= e(url('/rooms/')) ?>" method="get" class="search-form-grid" role="search">
                    <div class="field">
                        <label for="home-locality">Area</label>
                        <select id="home-locality" name="locality">
                            <option value="">All Varanasi</option>
                            <?php foreach (LOCALITIES as $name): ?>
                                <option value="<?= e($name) ?>"><?= e($name) ?></option>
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
                        <label for="home-tenant">For</label>
                        <select id="home-tenant" name="tenant">
                            <option value="">Anyone</option>
                            <?php foreach (TENANT_TYPES as $tt): ?>
                                <?php if ($tt === 'All Tenants') continue; ?>
                                <option value="<?= e($tt) ?>"><?= e($tt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="home-budget">Max Rent</label>
                        <select id="home-budget" name="max_rent">
                            <option value="">No Limit</option>
                            <option value="5000">Up to ₹5,000</option>
                            <option value="8000">Up to ₹8,000</option>
                            <option value="12000">Up to ₹12,000</option>
                            <option value="18000">Up to ₹18,000</option>
                            <option value="25000">Up to ₹25,000</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Search Rooms</button>
                </form>
            </div>

            <div class="quick-pills">
                <span>Popular:</span>
                <a href="<?= e(landing_url('lanka')) ?>">Room in Lanka</a>
                <a href="<?= e(landing_url('near-bhu')) ?>">Near BHU</a>
                <a href="<?= e(landing_url('durgakund')) ?>">Durgakund</a>
                <a href="<?= e(landing_url('sigra')) ?>">Sigra</a>
                <a href="<?= e(landing_url('pandeypur')) ?>">Pandeypur</a>
                <a href="<?= e(landing_url('single-room')) ?>">Single Room</a>
            </div>
        </div>

        <div class="hero-visual">
            <img src="<?= e(asset_url('assets/images/varanasi-room-rent-hero.jpg')) ?>"<?= img_dim_attrs('assets/images/varanasi-room-rent-hero.jpg') ?> alt="Sunlit room for rent in Varanasi with balcony view of Banaras rooftops and the Ganga" fetchpriority="high">
            <div class="hero-float-card">
                <div>
                    <strong>Rooms from <?= e(format_inr($minRentAll)) ?>/month</strong>
                    <span>Single rooms, PGs &amp; flats across Varanasi</span>
                </div>
                <a href="<?= e(url('/rooms/')) ?>" class="btn btn-primary btn-sm">Explore All</a>
            </div>
        </div>
    </div>
</section>

<section class="trust-strip" aria-label="Why Room Rent Varanasi">
    <div class="container trust-grid">
        <div class="trust-item">
            <div class="trust-icon" aria-hidden="true">🛡️</div>
            <div><strong>Verified Listings</strong><span>Photos, rent &amp; landmarks checked</span></div>
        </div>
        <div class="trust-item">
            <div class="trust-icon" aria-hidden="true">🎓</div>
            <div><strong>Student Friendly</strong><span>Boys, girls &amp; PG options near BHU</span></div>
        </div>
        <div class="trust-item">
            <div class="trust-icon" aria-hidden="true">📞</div>
            <div><strong>Direct Owner Contact</strong><span>Call or WhatsApp in one tap</span></div>
        </div>
        <div class="trust-item">
            <div class="trust-icon" aria-hidden="true">🏡</div>
            <div><strong>Free Owner Listing</strong><span>List your room in 2 minutes</span></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Featured Rooms for Rent in Varanasi</h2>
                <p>Hand-picked rooms, PGs and flats with photos, clear rent and deposit.</p>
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
            <?php foreach (seo_locality_pages() as $key => $lp): ?>
                <?php $st = $localityStats[$lp['name']] ?? ['count' => 0, 'min_rent' => null]; ?>
                <a href="<?= e(landing_url($key)) ?>" class="area-card area-card-compact">
                    <div class="area-card-top">
                        <h3>Room in <?= e($lp['name']) ?></h3>
                        <span class="area-badge"><?= e($lp['badge']) ?></span>
                    </div>
                    <div class="area-stats">
                        <span><?= (int) $st['count'] ?> <?= $st['count'] === 1 ? 'room' : 'rooms' ?></span>
                        <span><?= $st['min_rent'] ? 'From ' . e(format_inr($st['min_rent'])) : e($lp['avg_rent']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Find a Room by Your Need</h2>
                <p>Quick shortcuts to the most searched room types in Varanasi.</p>
            </div>
        </div>
        <div class="intent-grid">
            <?php foreach (seo_intent_pages() as $key => $ip): ?>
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

<section class="section section-alt">
    <div class="container content-narrow">
        <h2>Room Rent in Varanasi – Price Guide 2026</h2>
        <p>Rent in Varanasi depends mostly on distance from BHU, the main markets and the railway stations. Here is what tenants usually pay per month:</p>
        <div class="table-wrap">
            <table class="data-table rent-table">
                <thead><tr><th>Property Type</th><th>Typical Monthly Rent</th><th>Popular Areas</th></tr></thead>
                <tbody>
                    <tr><td>Single Room</td><td>₹3,000 – ₹9,000</td><td>Lanka, Sunderpur, Pandeypur, Bhojubeer</td></tr>
                    <tr><td>PG / Shared Room (with meals)</td><td>₹5,500 – ₹9,500</td><td>Durgakund, Lanka, Sigra</td></tr>
                    <tr><td>Studio Room</td><td>₹7,000 – ₹12,000</td><td>Assi Ghat, Ravindrapuri</td></tr>
                    <tr><td>1 BHK Flat</td><td>₹7,000 – ₹15,000</td><td>Sigra, Mahmoorganj, Cantt, Nadesar</td></tr>
                    <tr><td>2 BHK Flat</td><td>₹10,000 – ₹22,000</td><td>Mahmoorganj, Ravindrapuri, Sigra</td></tr>
                </tbody>
            </table>
        </div>

        <h2 style="margin-top:34px;">Why Rent Your Room Through Room Rent Varanasi?</h2>
        <p>Finding a room for rent in Varanasi usually means walking lane to lane looking for "To-Let" boards or depending on brokers. Room Rent Varanasi puts verified rooms in one place – with real photos, monthly rent, security deposit, furnishing, house rules and the exact landmark – so you can shortlist from your phone and only visit rooms that fit your budget.</p>
        <p>Whether you are a BHU or Kashi Vidyapith student looking for a single room near campus, a working professional who needs a 1 BHK in Sigra or Cantt, or a family searching for a 2 BHK in Mahmoorganj or Ravindrapuri, you can filter by area, budget, furnishing and amenities like Wi-Fi, AC, attached bathroom or meals. Prefer Hindi? Read our <a href="<?= e(landing_url('hindi')) ?>">Varanasi me room rent guide</a>.</p>
    </div>
</section>

<section class="section">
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
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Room Rent Varanasi – FAQs</h2>
                <p>Common questions about renting a room in Varanasi.</p>
            </div>
        </div>
        <div class="faq-list">
            <?php foreach ($homeFaqs as $i => $faq): ?>
                <div class="faq-item <?= $i === 0 ? 'open' : '' ?>">
                    <button type="button" class="faq-btn" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
                        <span><?= e($faq['q']) ?></span>
                        <span class="faq-sign" aria-hidden="true"><?= $i === 0 ? '−' : '+' ?></span>
                    </button>
                    <div class="faq-panel"><p><?= e($faq['a']) ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
