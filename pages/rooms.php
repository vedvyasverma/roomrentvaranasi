<?php
$filters = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'locality' => normalize_locality(trim((string) ($_GET['locality'] ?? ''))),
    'type' => trim((string) ($_GET['type'] ?? '')),
    'tenant' => trim((string) ($_GET['tenant'] ?? '')),
    'furnishing' => trim((string) ($_GET['furnishing'] ?? '')),
    'min_rent' => trim((string) ($_GET['min_rent'] ?? '')),
    'max_rent' => trim((string) ($_GET['max_rent'] ?? '')),
    'amenity' => trim((string) ($_GET['amenity'] ?? '')),
    'verified' => !empty($_GET['verified']) ? '1' : '',
    'sort' => trim((string) ($_GET['sort'] ?? 'newest')),
];

$allMatching = filter_listings($filters);
$totalResults = count($allMatching);
$perPage = 12;
$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$totalPages = max(1, (int) ceil($totalResults / $perPage));
$currentPage = min($currentPage, $totalPages);
$rooms = array_slice($allMatching, ($currentPage - 1) * $perPage, $perPage);

$hasFilters = (bool) array_filter($filters, static fn($v, $k) => $k !== 'sort' ? $v !== '' : ($v !== '' && $v !== 'newest'), ARRAY_FILTER_USE_BOTH);
$locKey = $filters['locality'] !== '' ? locality_key($filters['locality']) : null;

$crumbs = [['Home', '/'], ['All Rooms for Rent in Varanasi', '/rooms/']];
$seo = [
    'title' => 'All Rooms for Rent in Varanasi – Single Rooms, PGs & Flats',
    'description' => 'Browse ' . $totalResults . ' verified rooms for rent in Varanasi. Filter single rooms, PGs, studios and 1–2 BHK flats by area, rent, furnishing and amenities. Contact owners directly.',
    'canonical' => absolute_url('/rooms/'),
    'robots' => ($hasFilters || $currentPage > 1) ? 'noindex, follow' : 'index, follow, max-image-preview:large',
    'breadcrumbs' => $crumbs,
    'schema' => [item_list_schema($rooms, 'Rooms for rent in Varanasi')],
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>All Rooms for Rent in Varanasi</h1>
        <p>Filter verified single rooms, PGs, studios and flats by area, monthly rent, furnishing, tenant type and amenities.</p>
        <?php if ($locKey): ?>
            <p><a class="text-link" href="<?= e(landing_url($locKey)) ?>">Read the full guide: Room for rent in <?= e($filters['locality']) ?>, Varanasi →</a></p>
        <?php endif; ?>
    </div>
</section>

<section class="section">
    <div class="container listings-layout">
        <aside class="filter-panel">
            <div class="filter-head">
                <h2 class="aside-title" style="margin:0;">Filter Rooms</h2>
                <a href="<?= e(url('/rooms/')) ?>" class="text-link">Reset</a>
            </div>

            <form action="<?= e(url('/rooms/')) ?>" method="get" class="filter-stack">
                <div class="field">
                    <label for="f-q">Keyword / Landmark</label>
                    <input id="f-q" type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="e.g. BHU gate, AC, tiffin">
                </div>
                <div class="field">
                    <label for="f-locality">Area</label>
                    <select id="f-locality" name="locality">
                        <option value="">All Areas</option>
                        <?php foreach (active_locality_pages() as $lp): ?>
                            <option value="<?= e($lp['name']) ?>" <?= $filters['locality'] === $lp['name'] ? 'selected' : '' ?>><?= e($lp['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="f-type">Property Type</label>
                    <select id="f-type" name="type">
                        <option value="">All Types</option>
                        <?php foreach (PROPERTY_TYPES as $ptype): ?>
                            <option value="<?= e($ptype) ?>" <?= $filters['type'] === $ptype ? 'selected' : '' ?>><?= e($ptype) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="f-tenant">Preferred Tenant</label>
                    <select id="f-tenant" name="tenant">
                        <option value="">Anyone</option>
                        <?php foreach (TENANT_TYPES as $tt): ?>
                            <?php if ($tt === 'All Tenants') continue; ?>
                            <option value="<?= e($tt) ?>" <?= $filters['tenant'] === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="f-furnish">Furnishing</label>
                    <select id="f-furnish" name="furnishing">
                        <option value="">Any</option>
                        <?php foreach (FURNISHING_OPTIONS as $furn): ?>
                            <option value="<?= e($furn) ?>" <?= $filters['furnishing'] === $furn ? 'selected' : '' ?>><?= e($furn) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label>Monthly Budget (₹)</label>
                    <div class="budget-pair">
                        <input type="number" name="min_rent" min="0" step="500" value="<?= e($filters['min_rent']) ?>" placeholder="Min" aria-label="Minimum rent">
                        <input type="number" name="max_rent" min="0" step="500" value="<?= e($filters['max_rent']) ?>" placeholder="Max" aria-label="Maximum rent">
                    </div>
                </div>
                <div class="field">
                    <label for="f-amenity">Must-Have Amenity</label>
                    <select id="f-amenity" name="amenity">
                        <option value="">Any</option>
                        <?php foreach (AMENITIES_LIST as $am): ?>
                            <option value="<?= e($am) ?>" <?= $filters['amenity'] === $am ? 'selected' : '' ?>><?= e($am) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="f-sort">Sort By</label>
                    <select id="f-sort" name="sort">
                        <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest First</option>
                        <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>>Featured First</option>
                        <option value="rent_asc" <?= $filters['sort'] === 'rent_asc' ? 'selected' : '' ?>>Rent: Low to High</option>
                        <option value="rent_desc" <?= $filters['sort'] === 'rent_desc' ? 'selected' : '' ?>>Rent: High to Low</option>
                    </select>
                </div>
                <label class="checkbox-inline">
                    <input type="checkbox" name="verified" value="1" <?= $filters['verified'] === '1' ? 'checked' : '' ?>>
                    <span>Verified only</span>
                </label>
                <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
            </form>

            <div class="filter-links">
                <h2 class="aside-title">Browse by Area</h2>
                <div class="link-cloud link-cloud-sm">
                    <?php foreach (active_locality_pages() as $key => $lp): ?>
                        <a href="<?= e(landing_url($key)) ?>"><?= e($lp['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </aside>

        <div>
            <div class="listings-toolbar">
                <div><strong><?= (int) $totalResults ?></strong> <?= $totalResults === 1 ? 'room' : 'rooms' ?> for rent in <?= $filters['locality'] !== '' ? e($filters['locality']) . ', ' : '' ?>Varanasi</div>
                <div class="muted-sm">Can't find one? <a href="<?= e(url('/contact/')) ?>" class="text-link">Tell us your requirement</a></div>
            </div>

            <?php if (empty($rooms)): ?>
                <div class="empty-state">
                    <h2>No rooms matched these filters</h2>
                    <p>Try a higher budget or clear a filter – or tell us your requirement and we'll send options on WhatsApp.</p>
                    <div class="cta-actions" style="justify-content:center;">
                        <a href="<?= e(url('/rooms/')) ?>" class="btn btn-primary">Show All Rooms</a>
                        <a href="<?= e(url('/contact/')) ?>" class="btn btn-outline">Request a Room</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="rooms-grid rooms-grid-auto">
                    <?php foreach ($rooms as $room): ?>
                        <?php $headingTag = 'h2'; require ROOT_DIR . '/includes/listing-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="pagination" aria-label="Pagination">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php
                            $qp = array_filter($filters, static fn($v) => $v !== '');
                            if ($p > 1) { $qp['page'] = $p; }
                            $pageUrl = url('/rooms/') . ($qp ? '?' . http_build_query($qp) : '');
                            ?>
                            <a href="<?= e($pageUrl) ?>" class="btn btn-sm <?= $p === $currentPage ? 'btn-primary' : 'btn-outline' ?>" <?= $p === $currentPage ? 'aria-current="page"' : '' ?>><?= (int) $p ?></a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
