<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_admin();

$tab = (string) ($_GET['tab'] ?? 'listings');
if (!in_array($tab, ['listings', 'inquiries', 'submissions'], true)) {
    $tab = 'listings';
}

// Handle POST admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        set_flash('error', 'Invalid CSRF token. Action aborted.');
        redirect('index.php?tab=' . urlencode($tab));
    }

    $action = (string) ($_POST['action'] ?? '');
    $listings = get_all_listings();
    $inquiries = get_all_inquiries();
    $submissions = get_all_submissions();

    if ($action === 'save_listing') {
        $editId = trim((string) ($_POST['edit_id'] ?? ''));
        $title = trim((string) ($_POST['title'] ?? ''));
        $locality = trim((string) ($_POST['locality'] ?? 'Lanka'));
        if (!in_array($locality, LOCALITIES, true)) {
            $locality = 'Lanka';
        }
        $slugInput = trim((string) ($_POST['slug'] ?? ''));
        $independent = !empty($_POST['independent']);
        $coupleFriendly = !empty($_POST['couple_friendly']);
        $landmark = trim((string) ($_POST['landmark'] ?? ''));
        $propertyType = trim((string) ($_POST['property_type'] ?? 'Single Room'));
        $tenantType = trim((string) ($_POST['tenant_type'] ?? 'All Tenants'));
        $rent = max(500, (int) ($_POST['rent'] ?? 0));
        $depositRaw = trim((string) ($_POST['deposit'] ?? ''));
        $deposit = $depositRaw === '' ? null : (int) $depositRaw;
        $furnishing = trim((string) ($_POST['furnishing'] ?? 'Not Specified'));
        $floor = trim((string) ($_POST['floor'] ?? ''));
        $areaSqft = (int) ($_POST['area_sqft'] ?? 0);
        $minStay = trim((string) ($_POST['min_stay'] ?? ''));
        $availability = in_array($_POST['availability'] ?? '', ['Available', 'Occupied'], true) ? $_POST['availability'] : 'Available';
        $verified = !empty($_POST['verified']);
        $featured = !empty($_POST['featured']);
        $ownerName = trim((string) ($_POST['owner_name'] ?? 'Dwivedi Infra Realty'));
        $ownerPhone = trim((string) ($_POST['owner_phone'] ?? CONTACT_PHONE_DISPLAY));
        $amenities = array_values(array_intersect(AMENITIES_LIST, (array) ($_POST['amenities'] ?? [])));
        $description = trim((string) ($_POST['description'] ?? ''));
        $houseRules = trim((string) ($_POST['house_rules'] ?? ''));

        if (mb_strlen($title) < 4) {
            set_flash('error', 'Listing title must be at least 4 characters.');
            redirect('index.php?tab=listings');
        }

        $upload = handle_image_uploads('photos', 4);
        if (!empty($upload['errors'])) {
            set_flash('error', implode(' ', $upload['errors']));
            redirect('index.php?tab=listings');
        }

        if ($editId !== '') {
            $updated = false;
            foreach ($listings as &$item) {
                if (($item['id'] ?? '') === $editId) {
                    $images = !empty($upload['paths']) ? array_merge($upload['paths'], $item['images'] ?? []) : ($item['images'] ?? ['assets/images/single-room-for-rent-varanasi.jpg']);
                    $newSlug = $slugInput !== '' ? unique_listing_slug($slugInput, $listings, $editId) : ($item['slug'] ?? unique_listing_slug($title . ' ' . $locality . ' varanasi', $listings, $editId));
                    $item = array_merge($item, [
                        'slug' => $newSlug,
                        'independent' => $independent,
                        'couple_friendly' => $coupleFriendly,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'title' => $title,
                        'locality' => $locality,
                        'landmark' => $landmark,
                        'property_type' => $propertyType,
                        'tenant_type' => $tenantType,
                        'rent' => $rent,
                        'deposit' => $deposit,
                        'furnishing' => $furnishing,
                        'floor' => $floor,
                        'area_sqft' => $areaSqft,
                        'min_stay' => $minStay,
                        'availability' => $availability,
                        'verified' => $verified,
                        'featured' => $featured,
                        'owner_name' => $ownerName,
                        'owner_phone' => $ownerPhone,
                        'amenities' => $amenities,
                        'images' => array_slice(array_values(array_unique($images)), 0, 5),
                        'description' => $description,
                        'house_rules' => $houseRules,
                    ]);
                    $updated = true;
                    break;
                }
            }
            unset($item);
            save_all_listings($listings);
            set_flash('success', $updated ? 'Listing updated successfully.' : 'Listing not found.');
        } else {
            $newSlug = unique_listing_slug($slugInput !== '' ? $slugInput : $title . ' ' . $locality . ' varanasi', $listings);
            $newId = $newSlug;
            $images = !empty($upload['paths']) ? $upload['paths'] : ['assets/images/single-room-for-rent-varanasi.jpg'];
            array_unshift($listings, [
                'id' => $newId,
                'slug' => $newSlug,
                'independent' => $independent,
                'couple_friendly' => $coupleFriendly,
                'updated_at' => date('Y-m-d H:i:s'),
                'title' => $title,
                'locality' => $locality,
                'landmark' => $landmark,
                'property_type' => $propertyType,
                'tenant_type' => $tenantType,
                'rent' => $rent,
                'deposit' => $deposit,
                'furnishing' => $furnishing,
                'floor' => $floor,
                'area_sqft' => $areaSqft,
                'min_stay' => $minStay,
                'availability' => $availability,
                'verified' => $verified,
                'featured' => $featured,
                'owner_name' => $ownerName,
                'owner_phone' => $ownerPhone,
                'amenities' => $amenities,
                'images' => $images,
                'description' => $description,
                'house_rules' => $houseRules,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            save_all_listings($listings);
            set_flash('success', 'New room listing published live!');
        }
        redirect('index.php?tab=listings');
    }

    if ($action === 'toggle_availability') {
        $id = (string) ($_POST['id'] ?? '');
        foreach ($listings as &$item) {
            if (($item['id'] ?? '') === $id) {
                $item['availability'] = ($item['availability'] ?? 'Available') === 'Available' ? 'Occupied' : 'Available';
                break;
            }
        }
        unset($item);
        save_all_listings($listings);
        set_flash('success', 'Availability status updated.');
        redirect('index.php?tab=listings');
    }

    if ($action === 'toggle_verified') {
        $id = (string) ($_POST['id'] ?? '');
        foreach ($listings as &$item) {
            if (($item['id'] ?? '') === $id) {
                $item['verified'] = empty($item['verified']);
                break;
            }
        }
        unset($item);
        save_all_listings($listings);
        set_flash('success', 'Verification badge updated.');
        redirect('index.php?tab=listings');
    }

    if ($action === 'delete_listing') {
        $id = (string) ($_POST['id'] ?? '');
        $listings = array_values(array_filter($listings, static fn($i) => ($i['id'] ?? '') !== $id));
        save_all_listings($listings);
        set_flash('success', 'Listing deleted.');
        redirect('index.php?tab=listings');
    }

    if ($action === 'update_inquiry_status') {
        $id = (string) ($_POST['id'] ?? '');
        $status = (string) ($_POST['status'] ?? 'New');
        if (in_array($status, ['New', 'Contacted', 'Scheduled', 'Closed'], true)) {
            foreach ($inquiries as &$inq) {
                if (($inq['id'] ?? '') === $id) {
                    $inq['status'] = $status;
                    break;
                }
            }
            unset($inq);
            save_all_inquiries($inquiries);
            set_flash('success', 'Inquiry status updated to ' . $status . '.');
        }
        redirect('index.php?tab=inquiries');
    }

    if ($action === 'delete_inquiry') {
        $id = (string) ($_POST['id'] ?? '');
        $inquiries = array_values(array_filter($inquiries, static fn($i) => ($i['id'] ?? '') !== $id));
        save_all_inquiries($inquiries);
        set_flash('success', 'Inquiry deleted.');
        redirect('index.php?tab=inquiries');
    }

    if ($action === 'approve_submission') {
        $id = (string) ($_POST['id'] ?? '');
        foreach ($submissions as &$sub) {
            if (($sub['id'] ?? '') === $id && ($sub['status'] ?? 'Pending') !== 'Approved') {
                $newSlug = unique_listing_slug(($sub['title'] ?? 'room') . ' ' . ($sub['locality'] ?? '') . ' varanasi', $listings);
                $newId = $newSlug;
                array_unshift($listings, [
                    'id' => $newId,
                    'slug' => $newSlug,
                    'independent' => !empty($sub['independent']),
                    'couple_friendly' => !empty($sub['couple_friendly']),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'title' => $sub['title'] ?? 'Room in Varanasi',
                    'locality' => normalize_locality((string) ($sub['locality'] ?? 'Lanka')),
                    'landmark' => $sub['landmark'] ?? '',
                    'property_type' => $sub['property_type'] ?? 'Single Room',
                    'tenant_type' => $sub['tenant_type'] ?? 'All Tenants',
                    'rent' => (int) ($sub['rent'] ?? 5000),
                    'deposit' => (int) ($sub['deposit'] ?? 5000),
                    'furnishing' => $sub['furnishing'] ?? 'Semi-Furnished',
                    'floor' => $sub['floor'] ?? '1st Floor',
                    'area_sqft' => 0,
                    'min_stay' => $sub['min_stay'] ?? '3 Months',
                    'availability' => 'Available',
                    'verified' => true,
                    'featured' => false,
                    'owner_name' => $sub['owner_name'] ?? 'Owner',
                    'owner_phone' => $sub['owner_phone'] ?? CONTACT_PHONE_DISPLAY,
                    'amenities' => $sub['amenities'] ?? [],
                    'images' => $sub['images'] ?? ['assets/images/single-room-for-rent-varanasi.jpg'],
                    'description' => $sub['description'] ?? '',
                    'house_rules' => $sub['house_rules'] ?? '',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                $sub['status'] = 'Approved';
                save_all_listings($listings);
                save_all_submissions($submissions);
                set_flash('success', 'Owner property approved and published live!');
                break;
            }
        }
        unset($sub);
        redirect('index.php?tab=submissions');
    }

    if ($action === 'delete_submission') {
        $id = (string) ($_POST['id'] ?? '');
        $submissions = array_values(array_filter($submissions, static fn($s) => ($s['id'] ?? '') !== $id));
        save_all_submissions($submissions);
        set_flash('success', 'Submission removed.');
        redirect('index.php?tab=submissions');
    }
}

$listings = get_all_listings();
$inquiries = get_all_inquiries();
$submissions = get_all_submissions();

$availableCount = count(array_filter($listings, static fn($l) => ($l['availability'] ?? 'Available') === 'Available'));
$pendingSubsCount = count(array_filter($submissions, static fn($s) => ($s['status'] ?? 'Pending') === 'Pending'));
$newInqCount = count(array_filter($inquiries, static fn($i) => ($i['status'] ?? 'New') === 'New'));

$editListing = null;
if (!empty($_GET['edit'])) {
    $editListing = find_listing((string) $_GET['edit']);
    $tab = 'listings';
}

$seo = ['title' => 'Admin Dashboard – ' . SITE_NAME, 'robots' => 'noindex, nofollow'];
require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-shell">
    <div class="container">
        <div class="admin-header">
            <div>
                <h1 style="font-size:1.9rem;">Admin Dashboard</h1>
                <p style="margin:0; color:var(--ink-soft);">Manage Varanasi rooms, customer visit requests, and owner property submissions.</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="<?= e(url('/')) ?>" class="btn btn-outline btn-sm" target="_blank">View Live Site ↗</a>
                <a href="logout.php" class="btn btn-secondary btn-sm">Sign Out</a>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <small>Available Listings</small>
                <strong><?= (int) $availableCount ?> / <?= count($listings) ?></strong>
            </div>
            <div class="stat-card">
                <small>Total Inquiries</small>
                <strong><?= count($inquiries) ?></strong>
            </div>
            <div class="stat-card">
                <small>New Leads</small>
                <strong style="color:var(--accent);"><?= (int) $newInqCount ?></strong>
            </div>
            <div class="stat-card">
                <small>Pending Owner Submissions</small>
                <strong style="color:var(--teal);"><?= (int) $pendingSubsCount ?></strong>
            </div>
        </div>

        <div class="admin-tabs">
            <a href="index.php?tab=listings" class="admin-tab <?= $tab === 'listings' ? 'active' : '' ?>">
                <?= icon('home') ?> Listings (<?= count($listings) ?>)
            </a>
            <a href="index.php?tab=inquiries" class="admin-tab <?= $tab === 'inquiries' ? 'active' : '' ?>">
                <?= icon('inbox') ?> Inquiries &amp; Visits (<?= count($inquiries) ?>)
            </a>
            <a href="index.php?tab=submissions" class="admin-tab <?= $tab === 'submissions' ? 'active' : '' ?>">
                <?= icon('clipboard') ?> Owner Submissions (<?= (int) $pendingSubsCount ?> pending)
            </a>
        </div>

        <?php if ($tab === 'listings'): ?>
            <div class="form-card" style="margin-bottom:28px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                    <h2 style="font-size:1.35rem; margin:0;">
                        <?= $editListing ? 'Edit Listing: ' . e($editListing['title']) : '+ Add New Varanasi Listing' ?>
                    </h2>
                    <?php if ($editListing): ?>
                        <a href="index.php?tab=listings" class="btn btn-outline btn-sm">Cancel Edit</a>
                    <?php endif; ?>
                </div>

                <form method="post" action="index.php?tab=listings" enctype="multipart/form-data" class="filter-stack">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save_listing">
                    <input type="hidden" name="edit_id" value="<?= e($editListing['id'] ?? '') ?>">

                    <div class="form-grid-2">
                        <div class="field">
                            <label>Property Title *</label>
                            <input type="text" name="title" required value="<?= e($editListing['title'] ?? '') ?>" placeholder="e.g. Furnished Single Room near BHU Lanka">
                        </div>
                        <div class="field">
                            <label>Locality *</label>
                            <select name="locality">
                                <?php foreach (LOCALITIES as $locName): ?>
                                    <option value="<?= e($locName) ?>" <?= normalize_locality((string) ($editListing['locality'] ?? 'Lanka')) === $locName ? 'selected' : '' ?>><?= e($locName) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>URL Slug (SEO)</label>
                            <input type="text" name="slug" value="<?= e($editListing['slug'] ?? '') ?>" placeholder="auto: single-room-for-rent-in-lanka-varanasi" pattern="[a-z0-9-]*">
                            <small class="muted-sm">Lowercase words with hyphens. Leave blank to auto-generate. Changing it changes the page URL.</small>
                        </div>
                        <div class="field">
                            <label>Listing Type Flags</label>
                            <div class="check-row">
                                <label class="checkbox-inline"><input type="checkbox" name="independent" value="1" <?= !empty($editListing['independent']) ? 'checked' : '' ?>> <span>Independent</span></label>
                                <label class="checkbox-inline"><input type="checkbox" name="couple_friendly" value="1" <?= !empty($editListing['couple_friendly']) ? 'checked' : '' ?>> <span>Couple friendly</span></label>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>Landmark / Address Note</label>
                            <input type="text" name="landmark" value="<?= e($editListing['landmark'] ?? '') ?>" placeholder="e.g. 250m from BHU Main Gate">
                        </div>
                        <div class="field">
                            <label>Property Type</label>
                            <select name="property_type">
                                <?php foreach (PROPERTY_TYPES as $ptype): ?>
                                    <option value="<?= e($ptype) ?>" <?= ($editListing['property_type'] ?? 'Single Room') === $ptype ? 'selected' : '' ?>><?= e($ptype) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>Preferred Tenants</label>
                            <select name="tenant_type">
                                <?php foreach (TENANT_TYPES as $tt): ?>
                                    <option value="<?= e($tt) ?>" <?= ($editListing['tenant_type'] ?? 'All Tenants') === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label>Furnishing</label>
                            <select name="furnishing">
                                <?php foreach (FURNISHING_OPTIONS as $furn): ?>
                                    <option value="<?= e($furn) ?>" <?= ($editListing['furnishing'] ?? 'Semi-Furnished') === $furn ? 'selected' : '' ?>><?= e($furn) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>Monthly Rent (₹) *</label>
                            <input type="number" name="rent" required min="500" step="100" value="<?= e((string) ($editListing['rent'] ?? '')) ?>">
                        </div>
                        <div class="field">
                            <label>Security Deposit (₹)</label>
                            <input type="number" name="deposit" min="0" step="100" value="<?= e((string) ($editListing['deposit'] ?? '')) ?>" placeholder="Leave blank if ask owner">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>Floor &amp; Area (sq.ft)</label>
                            <div class="budget-pair">
                                <input type="text" name="floor" value="<?= e($editListing['floor'] ?? '') ?>" placeholder="e.g. 2nd Floor">
                                <input type="number" name="area_sqft" value="<?= e((string) ($editListing['area_sqft'] ?? '0')) ?>" placeholder="Sq.ft">
                            </div>
                        </div>
                        <div class="field">
                            <label>Min Stay &amp; Availability</label>
                            <div class="budget-pair">
                                <input type="text" name="min_stay" value="<?= e($editListing['min_stay'] ?? '') ?>" placeholder="e.g. 11 Months">
                                <select name="availability">
                                    <option value="Available" <?= ($editListing['availability'] ?? 'Available') === 'Available' ? 'selected' : '' ?>>Available</option>
                                    <option value="Occupied" <?= ($editListing['availability'] ?? '') === 'Occupied' ? 'selected' : '' ?>>Occupied</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>Owner Name</label>
                            <input type="text" name="owner_name" value="<?= e($editListing['owner_name'] ?? 'Dwivedi Infra Realty') ?>">
                        </div>
                        <div class="field">
                            <label>Owner Phone</label>
                            <input type="text" name="owner_phone" value="<?= e($editListing['owner_phone'] ?? CONTACT_PHONE_DISPLAY) ?>">
                        </div>
                    </div>

                    <div class="field">
                        <label>Amenities</label>
                        <div class="amenities-check-grid">
                            <?php $existingAmenities = $editListing['amenities'] ?? ['Wi-Fi', 'RO Water']; ?>
                            <?php foreach (AMENITIES_LIST as $am): ?>
                                <label class="check-pill">
                                    <input type="checkbox" name="amenities[]" value="<?= e($am) ?>" <?= in_array($am, $existingAmenities, true) ? 'checked' : '' ?>>
                                    <span><?= e($am) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="field">
                        <label>Description</label>
                        <textarea name="description" rows="3"><?= e($editListing['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-grid-2">
                        <div class="field">
                            <label>House Rules</label>
                            <input type="text" name="house_rules" value="<?= e($editListing['house_rules'] ?? '') ?>">
                        </div>
                        <div class="field">
                            <label>Upload Photos (optional, max 4)</label>
                            <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-max-files="4">
                        </div>
                    </div>

                    <div style="display:flex; gap:18px; flex-wrap:wrap;">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="verified" value="1" <?= !isset($editListing) || !empty($editListing['verified']) ? 'checked' : '' ?>>
                            <span>Verified Badge</span>
                        </label>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="featured" value="1" <?= !empty($editListing['featured']) ? 'checked' : '' ?>>
                            <span>Show in Homepage Featured</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary"><?= $editListing ? 'Save Listing Changes' : 'Publish New Listing' ?></button>
                </form>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Locality</th>
                            <th>Rent</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listings as $item): ?>
                            <tr>
                                <td>
                                    <strong><a href="<?= e(room_url($item)) ?>" target="_blank"><?= e($item['title']) ?></a></strong><br>
                                    <small style="color:var(--muted);">/room/<?= e($item['slug'] ?? '') ?>/</small><br>
                                    <small style="color:var(--muted);"><?= e($item['property_type']) ?> · <?= e($item['tenant_type']) ?></small>
                                </td>
                                <td><?= e($item['locality']) ?></td>
                                <td><strong><?= e(format_inr($item['rent'] ?? 0)) ?></strong></td>
                                <td>
                                    <span class="status-pill status-<?= strtolower((string) ($item['availability'] ?? 'available')) ?>">
                                        <?= e($item['availability'] ?? 'Available') ?>
                                    </span>
                                    <?php if (!empty($item['verified'])): ?>
                                        <span class="status-pill status-approved icon-row"><?= icon('check') ?> Verified</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="inline-actions">
                                        <a href="index.php?tab=listings&amp;edit=<?= urlencode((string) $item['id']) ?>" class="btn btn-outline btn-sm">Edit</a>
                                        <form method="post" action="index.php?tab=listings">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="toggle_availability">
                                            <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                            <button type="submit" class="btn btn-outline btn-sm">Toggle Status</button>
                                        </form>
                                        <form method="post" action="index.php?tab=listings">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="toggle_verified">
                                            <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                            <button type="submit" class="btn btn-outline btn-sm">Verify</button>
                                        </form>
                                        <form method="post" action="index.php?tab=listings" onsubmit="return confirm('Delete this listing permanently?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete_listing">
                                            <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($tab === 'inquiries'): ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Lead</th>
                            <th>Property / Area</th>
                            <th>Move-In &amp; Message</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($inquiries)): ?>
                            <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--muted);">No inquiries received yet. Visit requests from room pages and the contact form appear here.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($inquiries as $inq): ?>
                            <?php $inqPhoneDigits = preg_replace('/\D+/', '', (string) ($inq['phone'] ?? '')); ?>
                            <tr>
                                <td>
                                    <strong><?= e($inq['name'] ?? '') ?></strong><br>
                                    <a href="tel:<?= e($inq['phone'] ?? '') ?>" style="color:var(--accent); font-weight:700;"><?= e($inq['phone'] ?? '') ?></a><br>
                                    <small style="color:var(--muted);"><?= e($inq['tenant_type'] ?? '') ?></small>
                                </td>
                                <td>
                                    <strong><?= e($inq['listing_title'] ?? 'Custom Requirement') ?></strong><br>
                                    <small class="icon-row" style="color:var(--muted);"><?= icon('map-pin') ?> <?= e($inq['locality'] ?? 'Varanasi') ?></small>
                                </td>
                                <td>
                                    <small style="color:var(--muted);">Move-in: <?= e($inq['move_in_date'] ?? '-') ?> · <?= e($inq['created_at'] ?? '') ?></small><br>
                                    <span><?= e($inq['message'] ?? '') ?></span>
                                </td>
                                <td>
                                    <span class="status-pill status-<?= strtolower((string) ($inq['status'] ?? 'new')) ?>">
                                        <?= e($inq['status'] ?? 'New') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="inline-actions">
                                        <?php if ($inqPhoneDigits !== ''): ?>
                                            <a href="https://wa.me/<?= e(strlen($inqPhoneDigits) === 10 ? '91' . $inqPhoneDigits : $inqPhoneDigits) ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm">WhatsApp</a>
                                        <?php endif; ?>
                                        <form method="post" action="index.php?tab=inquiries" style="display:flex; gap:4px;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="update_inquiry_status">
                                            <input type="hidden" name="id" value="<?= e($inq['id']) ?>">
                                            <select name="status" onchange="this.form.submit()" style="padding:5px 8px; border-radius:6px; border:1px solid var(--border);">
                                                <?php foreach (['New', 'Contacted', 'Scheduled', 'Closed'] as $st): ?>
                                                    <option value="<?= e($st) ?>" <?= ($inq['status'] ?? 'New') === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </form>
                                        <form method="post" action="index.php?tab=inquiries" onsubmit="return confirm('Delete this inquiry?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete_inquiry">
                                            <input type="hidden" name="id" value="<?= e($inq['id']) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Submitted Property</th>
                            <th>Owner</th>
                            <th>Rent &amp; Type</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($submissions)): ?>
                            <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--muted);">No owner property submissions yet. Owners can submit rooms at Post Property.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($submissions as $sub): ?>
                            <tr>
                                <td>
                                    <strong><?= e($sub['title'] ?? '') ?></strong><br>
                                    <small class="icon-row" style="color:var(--muted);"><?= icon('map-pin') ?> <?= e($sub['locality'] ?? '') ?> — <?= e($sub['landmark'] ?? '') ?></small><br>
                                    <small><?= e($sub['description'] ?? '') ?></small>
                                </td>
                                <td>
                                    <strong><?= e($sub['owner_name'] ?? '') ?></strong><br>
                                    <span><?= e($sub['owner_phone'] ?? '') ?></span>
                                </td>
                                <td>
                                    <strong><?= e(format_inr($sub['rent'] ?? 0)) ?>/mo</strong><br>
                                    <small><?= e($sub['property_type'] ?? '') ?> · <?= e($sub['tenant_type'] ?? '') ?></small>
                                </td>
                                <td>
                                    <span class="status-pill status-<?= strtolower((string) ($sub['status'] ?? 'pending')) ?>">
                                        <?= e($sub['status'] ?? 'Pending') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="inline-actions">
                                        <?php if (($sub['status'] ?? 'Pending') !== 'Approved'): ?>
                                            <form method="post" action="index.php?tab=submissions">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="approve_submission">
                                                <input type="hidden" name="id" value="<?= e($sub['id']) ?>">
                                                <button type="submit" class="btn btn-primary btn-sm"><?= icon('check') ?> Approve &amp; Publish</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="post" action="index.php?tab=submissions" onsubmit="return confirm('Delete this submission?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete_submission">
                                            <input type="hidden" name="id" value="<?= e($sub['id']) ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
