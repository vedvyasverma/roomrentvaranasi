<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/storage.php';

$filters = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'locality' => trim((string) ($_GET['locality'] ?? '')),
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

// Pagination
$perPage = 9;
$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$totalPages = max(1, (int) ceil($totalResults / $perPage));
if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}
$offset = ($currentPage - 1) * $perPage;
$rooms = array_slice($allMatching, $offset, $perPage);

$pageTitle = ($filters['locality'] ? $filters['locality'] . ' Rooms & Flats — ' : 'Browse Rooms in Varanasi — ') . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1><?= $filters['locality'] ? 'Rooms &amp; Flats in ' . e($filters['locality']) : 'Browse Rooms, PGs &amp; Flats in Varanasi' ?></h1>
        <p>Filter verified properties by Varanasi locality, monthly rent, furnishing, tenant preference, and amenities.</p>
    </div>
</section>

<section class="section">
    <div class="container listings-layout">
        <aside class="filter-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                <h3 style="margin:0;">Filter Properties</h3>
                <a href="listings.php" style="font-size:0.82rem; color:var(--accent); font-weight:700;">Reset All</a>
            </div>

            <form action="listings.php" method="get" class="filter-stack">
                <div class="field">
                    <label for="f-q">Keyword / Landmark</label>
                    <input id="f-q" type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="e.g. BHU Gate, AC, tiffin">
                </div>

                <div class="field">
                    <label for="f-locality">Varanasi Locality</label>
                    <select id="f-locality" name="locality">
                        <option value="">All Localities</option>
                        <?php foreach (VARANASI_LOCALITIES as $locName => $meta): ?>
                            <option value="<?= e($locName) ?>" <?= $filters['locality'] === $locName ? 'selected' : '' ?>>
                                <?= e($locName) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="f-type">Property Type</label>
                    <select id="f-type" name="type">
                        <option value="">All Types</option>
                        <?php foreach (PROPERTY_TYPES as $ptype): ?>
                            <option value="<?= e($ptype) ?>" <?= $filters['type'] === $ptype ? 'selected' : '' ?>>
                                <?= e($ptype) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="f-tenant">Preferred Tenant</label>
                    <select id="f-tenant" name="tenant">
                        <option value="">Anyone</option>
                        <?php foreach (TENANT_TYPES as $tt): ?>
                            <?php if ($tt === 'All Tenants') continue; ?>
                            <option value="<?= e($tt) ?>" <?= $filters['tenant'] === $tt ? 'selected' : '' ?>>
                                <?= e($tt) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="f-furnish">Furnishing</label>
                    <select id="f-furnish" name="furnishing">
                        <option value="">Any Furnishing</option>
                        <?php foreach (FURNISHING_OPTIONS as $furn): ?>
                            <option value="<?= e($furn) ?>" <?= $filters['furnishing'] === $furn ? 'selected' : '' ?>>
                                <?= e($furn) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>Monthly Budget (₹)</label>
                    <div class="budget-pair">
                        <input type="number" name="min_rent" min="0" step="500" value="<?= e($filters['min_rent']) ?>" placeholder="Min ₹">
                        <input type="number" name="max_rent" min="0" step="500" value="<?= e($filters['max_rent']) ?>" placeholder="Max ₹">
                    </div>
                </div>

                <div class="field">
                    <label for="f-amenity">Must-Have Amenity</label>
                    <select id="f-amenity" name="amenity">
                        <option value="">Any Amenity</option>
                        <?php foreach (AMENITIES_LIST as $am): ?>
                            <option value="<?= e($am) ?>" <?= $filters['amenity'] === $am ? 'selected' : '' ?>>
                                <?= e($am) ?>
                            </option>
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
                    <span>Verified Properties Only</span>
                </label>

                <button type="submit" class="btn btn-primary btn-block">Apply Filters</button>
            </form>
        </aside>

        <div>
            <div class="listings-toolbar">
                <div>
                    <strong><?= (int) $totalResults ?></strong> <?= $totalResults === 1 ? 'property' : 'properties' ?> available in Varanasi
                </div>
                <div style="font-size:0.86rem; color:var(--muted);">
                    Need custom help? <a href="contact.php" style="color:var(--accent); font-weight:700;">Submit Requirement</a>
                </div>
            </div>

            <?php
            $activeChips = [];
            if ($filters['q'] !== '') $activeChips[] = 'Search: ' . $filters['q'];
            if ($filters['locality'] !== '') $activeChips[] = 'Area: ' . $filters['locality'];
            if ($filters['type'] !== '') $activeChips[] = 'Type: ' . $filters['type'];
            if ($filters['tenant'] !== '') $activeChips[] = 'For: ' . $filters['tenant'];
            if ($filters['furnishing'] !== '') $activeChips[] = $filters['furnishing'];
            if ($filters['min_rent'] !== '') $activeChips[] = 'Min ' . format_inr($filters['min_rent']);
            if ($filters['max_rent'] !== '') $activeChips[] = 'Max ' . format_inr($filters['max_rent']);
            if ($filters['amenity'] !== '') $activeChips[] = 'Has ' . $filters['amenity'];
            if ($filters['verified'] === '1') $activeChips[] = 'Verified Only';
            ?>

            <?php if ($activeChips): ?>
                <div class="active-chips">
                    <?php foreach ($activeChips as $chip): ?>
                        <span class="active-chip"><?= e($chip) ?></span>
                    <?php endforeach; ?>
                    <a href="listings.php" class="active-chip" style="background:#fff; border:1px solid var(--border); color:var(--ink);">✕ Clear</a>
                </div>
            <?php endif; ?>

            <?php if (empty($rooms)): ?>
                <div class="empty-state">
                    <h3>No exact rooms matched these filters</h3>
                    <p style="color:var(--ink-soft); margin:8px 0 18px;">
                        Try increasing your budget or clearing one of the filters — or tell us your requirement and we'll arrange options on WhatsApp.
                    </p>
                    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                        <a href="listings.php" class="btn btn-primary">Show All Properties</a>
                        <a href="contact.php" class="btn btn-outline">Request Custom Room</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="rooms-grid" style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
                    <?php foreach ($rooms as $room): ?>
                        <?php require __DIR__ . '/includes/listing-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <div style="display:flex; gap:8px; justify-content:center; margin-top:28px; flex-wrap:wrap;">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php
                            $queryParams = array_filter($filters, static fn($v) => $v !== '');
                            $queryParams['page'] = $p;
                            $pageUrl = 'listings.php?' . http_build_query($queryParams);
                            ?>
                            <a href="<?= e($pageUrl) ?>" class="btn btn-sm <?= $p === $currentPage ? 'btn-primary' : 'btn-outline' ?>">
                                <?= (int) $p ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
