<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/storage.php';

$featuredRooms = array_slice(
    filter_listings(['sort' => 'featured']),
    0,
    6
);
$localityStats = get_locality_stats();
$totalAvailable = count(filter_listings([]));

$pageTitle = SITE_NAME . ' — Verified Rooms, PGs & Flats on Rent in Varanasi';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-eyebrow">✨ <?= (int) $totalAvailable ?>+ Verified Rooms &amp; Flats Ready to Move in Kashi</span>
            <h1>Find Clean, Verified <span class="highlight">Rooms, PGs &amp; Flats</span> in Varanasi</h1>
            <p class="hero-sub">
                From BHU Lanka and Durgakund student stays to peaceful studios near Assi Ghat and family 2 BHKs in Sigra &amp; Mahmoorganj — book direct visits with zero brokerage confusion.
            </p>

            <div class="search-box">
                <form action="listings.php" method="get" class="search-form-grid">
                    <div class="field">
                        <label for="home-locality">Locality</label>
                        <select id="home-locality" name="locality">
                            <option value="">All Varanasi</option>
                            <?php foreach (VARANASI_LOCALITIES as $locName => $meta): ?>
                                <option value="<?= e($locName) ?>"><?= e($locName) ?></option>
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
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>

            <div class="quick-pills">
                <span>Popular:</span>
                <a href="listings.php?locality=<?= urlencode('BHU Lanka') ?>">BHU Lanka</a>
                <a href="listings.php?locality=<?= urlencode('Assi Ghat') ?>">Assi Ghat</a>
                <a href="listings.php?locality=<?= urlencode('Durgakund') ?>">Durgakund PG</a>
                <a href="listings.php?locality=<?= urlencode('Sigra') ?>">Sigra 1 BHK</a>
                <a href="listings.php?locality=<?= urlencode('Mahmoorganj') ?>">Mahmoorganj Family</a>
            </div>
        </div>

        <div class="hero-visual">
            <img src="assets/images/hero-varanasi.jpg" alt="Sunlit Varanasi apartment balcony overlooking Kashi rooftops and Ganga">
            <div class="hero-float-card">
                <div>
                    <strong>Starting from ₹4,500/month</strong>
                    <span>Verified Rooms near BHU, Assi &amp; Sigra</span>
                </div>
                <a href="listings.php" class="btn btn-primary btn-sm">Explore All</a>
            </div>
        </div>
    </div>
</section>

<section class="trust-strip">
    <div class="container trust-grid">
        <div class="trust-item">
            <div class="trust-icon">🛡️</div>
            <div>
                <strong>Verified Varanasi Properties</strong>
                <span>Photos, landmarks &amp; rent checked upfront</span>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon">🎓</div>
            <div>
                <strong>BHU &amp; Coaching Friendly</strong>
                <span>Dedicated boys, girls &amp; family filters</span>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon">📅</div>
            <div>
                <strong>Fast Visit Scheduling</strong>
                <span>Book a visit online or via WhatsApp</span>
            </div>
        </div>
        <div class="trust-item">
            <div class="trust-icon">🏡</div>
            <div>
                <strong>Free Owner Listing</strong>
                <span>List your room, PG or flat in 2 minutes</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Featured Rooms, PGs &amp; Flats in Varanasi</h2>
                <p>Handpicked, clean stays across Lanka, Assi Ghat, Durgakund, Sigra, Mahmoorganj, and Ravindrapuri.</p>
            </div>
            <a href="listings.php" class="btn btn-outline">View All <?= (int) $totalAvailable ?> Listings →</a>
        </div>

        <div class="rooms-grid">
            <?php foreach ($featuredRooms as $room): ?>
                <?php require __DIR__ . '/includes/listing-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Explore by Varanasi Locality</h2>
                <p>Choose the right neighborhood based on BHU proximity, ghat access, coaching hubs, or family calm.</p>
            </div>
            <a href="areas.php" class="btn btn-outline">Full Area Guide →</a>
        </div>

        <div class="areas-grid">
            <?php foreach (array_slice($localityStats, 0, 6, true) as $locName => $stat): ?>
                <a href="listings.php?locality=<?= urlencode($locName) ?>" class="area-card">
                    <div class="area-card-top">
                        <h3><?= e($locName) ?></h3>
                        <span class="area-badge"><?= e($stat['meta']['badge']) ?></span>
                    </div>
                    <p><?= e($stat['meta']['description']) ?></p>
                    <div class="area-stats">
                        <span><?= (int) $stat['count'] ?> Active <?= $stat['count'] === 1 ? 'Stay' : 'Stays' ?></span>
                        <span><?= $stat['min_rent'] ? 'From ' . e(format_inr($stat['min_rent'])) : e($stat['meta']['avg_rent']) ?></span>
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
                <h2>How Renting Works in 3 Easy Steps</h2>
                <p>Simple, transparent rental discovery for newcomers, students, and families arriving in Varanasi.</p>
            </div>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-num">1</div>
                <h3>Filter by Area &amp; Budget</h3>
                <p>Narrow down by BHU Lanka, Assi, Sigra, or Mahmoorganj, preferred tenant type, furnishing, and Wi-Fi/AC amenities.</p>
            </div>
            <div class="step-card">
                <div class="step-num">2</div>
                <h3>Schedule Visit or WhatsApp</h3>
                <p>Submit a quick visit inquiry directly on the room page or message the local desk on WhatsApp for live availability.</p>
            </div>
            <div class="step-card">
                <div class="step-num">3</div>
                <h3>Inspect &amp; Move In</h3>
                <p>Visit the room in person, review clear rent &amp; security deposit terms, complete ID verification, and shift comfortably.</p>
            </div>
        </div>

        <div class="cta-banner" style="margin-top: 42px;">
            <div>
                <h2>Own a Room, PG, or Flat in Varanasi?</h2>
                <p>Post your vacant property for free and connect directly with genuine BHU students, working professionals, and verified families.</p>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <a href="post-property.php" class="btn btn-primary btn-lg">+ Post Your Property Free</a>
                <a href="contact.php" class="btn btn-outline btn-lg">Talk to Our Team</a>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers about renting a room, PG, or flat in Varanasi.</p>
            </div>
        </div>

        <div class="faq-list">
            <div class="faq-item open">
                <button type="button" class="faq-btn">
                    <span>Which areas are best for BHU &amp; IIT-BHU students?</span>
                    <span class="faq-sign">−</span>
                </button>
                <div class="faq-panel">
                    BHU Lanka, Saket Nagar, Hyderabad Gate, Assi Ghat, and Durgakund are the top choices for students due to 5–10 minute walking or e-rickshaw access to BHU campus, tiffin centers, and study libraries.
                </div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-btn">
                    <span>What is the usual security deposit in Varanasi?</span>
                    <span class="faq-sign">+</span>
                </button>
                <div class="faq-panel">
                    Most single rooms and PGs in Varanasi take 1 month's rent as refundable security deposit (some hostels take ₹3,000–₹5,000), while 2 BHK family flats typically take 1–2 months' rent.
                </div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-btn">
                    <span>How can landlords list their vacant room or flat on this website?</span>
                    <span class="faq-sign">+</span>
                </button>
                <div class="faq-panel">
                    Click <a href="post-property.php" style="color:var(--accent);font-weight:700;">Post Property</a> in the top menu, upload up to 4 room photos, enter rent and locality details, and submit. Once approved in the admin dashboard, your listing goes live immediately.
                </div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-btn">
                    <span>Are electricity and Wi-Fi included in the monthly rent?</span>
                    <span class="faq-sign">+</span>
                </button>
                <div class="faq-panel">
                    Many PGs include Wi-Fi and RO water in the rent, while room electricity (especially AC usage) is usually billed separately via sub-meter. Exact inclusions are listed clearly on every room's detail page.
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
