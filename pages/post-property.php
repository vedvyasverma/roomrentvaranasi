<?php
$errors = [];
$form = [
    'title' => '', 'locality' => 'Lanka', 'landmark' => '', 'property_type' => 'Single Room',
    'tenant_type' => 'Students (Boys)', 'rent' => '', 'deposit' => '', 'furnishing' => 'Semi-Furnished',
    'floor' => '', 'min_stay' => '3 Months', 'owner_name' => '', 'owner_phone' => '',
    'amenities' => ['Wi-Fi', 'RO Water'], 'description' => '', 'house_rules' => '',
    'independent' => false, 'couple_friendly' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please try submitting again.';
    } else {
        foreach (['title', 'locality', 'landmark', 'property_type', 'tenant_type', 'rent', 'deposit', 'furnishing', 'floor', 'min_stay', 'owner_name', 'owner_phone', 'description', 'house_rules'] as $f) {
            $form[$f] = trim((string) ($_POST[$f] ?? ''));
        }
        $form['amenities'] = array_values(array_intersect(AMENITIES_LIST, (array) ($_POST['amenities'] ?? [])));
        $form['independent'] = !empty($_POST['independent']);
        $form['couple_friendly'] = !empty($_POST['couple_friendly']);

        if (mb_strlen($form['title']) < 5) {
            $errors[] = 'Please enter a descriptive title (at least 5 characters).';
        }
        if (!in_array($form['locality'], LOCALITIES, true)) {
            $errors[] = 'Please select a valid Varanasi area.';
        }
        if (!in_array($form['property_type'], PROPERTY_TYPES, true)) {
            $errors[] = 'Please select a valid property type.';
        }
        if ((int) $form['rent'] < 1000) {
            $errors[] = 'Monthly rent should be at least ₹1,000.';
        }
        if (mb_strlen($form['owner_name']) < 2) {
            $errors[] = 'Please enter the owner or caretaker name.';
        }
        if (strlen(preg_replace('/\D+/', '', $form['owner_phone'])) < 10) {
            $errors[] = 'Please enter a valid 10-digit phone or WhatsApp number.';
        }

        $uploadResult = ['paths' => [], 'errors' => []];
        if (empty($errors)) {
            $uploadResult = handle_image_uploads('photos', 4);
            $errors = array_merge($errors, $uploadResult['errors']);
        }

        if (empty($errors)) {
            add_submission([
                'title' => $form['title'],
                'locality' => $form['locality'],
                'landmark' => $form['landmark'],
                'property_type' => $form['property_type'],
                'tenant_type' => in_array($form['tenant_type'], TENANT_TYPES, true) ? $form['tenant_type'] : 'All Tenants',
                'rent' => (int) $form['rent'],
                'deposit' => $form['deposit'] !== '' ? (int) $form['deposit'] : (int) $form['rent'],
                'furnishing' => in_array($form['furnishing'], FURNISHING_OPTIONS, true) ? $form['furnishing'] : 'Semi-Furnished',
                'floor' => $form['floor'] ?: 'Ground Floor',
                'min_stay' => $form['min_stay'] ?: '3 Months',
                'owner_name' => $form['owner_name'],
                'owner_phone' => $form['owner_phone'],
                'amenities' => $form['amenities'],
                'independent' => $form['independent'],
                'couple_friendly' => $form['couple_friendly'],
                'images' => $uploadResult['paths'] ?: ['assets/images/single-room-for-rent-varanasi.jpg'],
                'description' => $form['description'] ?: $form['property_type'] . ' for rent in ' . $form['locality'] . ', Varanasi.',
                'house_rules' => $form['house_rules'] ?: 'Valid Aadhaar / ID verification required at move-in.',
            ]);
            set_flash('success', 'Thank you! Your property has been submitted and will go live after a quick review.');
            redirect(url('/post-property/'));
        }
    }
}

$crumbs = [['Home', '/'], ['List Your Room', '/post-property/']];
$seo = [
    'title' => 'List Your Room for Rent in Varanasi – Free Owner Listing',
    'description' => 'Have a room, PG or flat for rent in Varanasi? List it free with photos and get calls from genuine students, professionals and families. Takes 2 minutes.',
    'canonical' => absolute_url('/post-property/'),
    'breadcrumbs' => $crumbs,
];
require ROOT_DIR . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <?php require ROOT_DIR . '/includes/breadcrumbs.php'; ?>
        <h1>List Your Room for Rent in Varanasi – Free</h1>
        <p>Add photos, rent and area details. After a quick check your listing goes live with its own page, so tenants across Varanasi can find and contact you.</p>
    </div>
</section>

<section class="section">
    <div class="container content-narrow">
        <?php if ($errors): ?>
            <div class="alert alert-error"><div><?php foreach ($errors as $err): ?><div>• <?= e($err) ?></div><?php endforeach; ?></div></div>
        <?php endif; ?>

        <form method="post" action="<?= e(url('/post-property/')) ?>" enctype="multipart/form-data" class="form-card filter-stack">
            <?= csrf_field() ?>
            <h2 class="form-step">1. Property Details</h2>
            <div class="field">
                <label for="p-title">Listing Title *</label>
                <input id="p-title" type="text" name="title" required value="<?= e($form['title']) ?>" placeholder="e.g. Furnished Single Room with AC near BHU Lanka Gate">
            </div>
            <div class="form-grid-2">
                <div class="field">
                    <label for="p-locality">Area *</label>
                    <select id="p-locality" name="locality" required>
                        <?php foreach (LOCALITIES as $name): ?>
                            <option value="<?= e($name) ?>" <?= $form['locality'] === $name ? 'selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="p-landmark">Nearby Landmark / Colony</label>
                    <input id="p-landmark" type="text" name="landmark" value="<?= e($form['landmark']) ?>" placeholder="e.g. 300m from Ravidas Gate">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="field">
                    <label for="p-type">Property Type *</label>
                    <select id="p-type" name="property_type" required>
                        <?php foreach (PROPERTY_TYPES as $ptype): ?>
                            <option value="<?= e($ptype) ?>" <?= $form['property_type'] === $ptype ? 'selected' : '' ?>><?= e($ptype) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="p-tenant">Preferred Tenants</label>
                    <select id="p-tenant" name="tenant_type">
                        <?php foreach (TENANT_TYPES as $tt): ?>
                            <option value="<?= e($tt) ?>" <?= $form['tenant_type'] === $tt ? 'selected' : '' ?>><?= e($tt) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="field">
                    <label for="p-rent">Monthly Rent (₹) *</label>
                    <input id="p-rent" type="number" name="rent" required min="1000" step="100" value="<?= e($form['rent']) ?>" placeholder="e.g. 6500">
                </div>
                <div class="field">
                    <label for="p-deposit">Security Deposit (₹)</label>
                    <input id="p-deposit" type="number" name="deposit" min="0" step="100" value="<?= e($form['deposit']) ?>" placeholder="Blank = 1 month rent">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="field">
                    <label for="p-furnish">Furnishing</label>
                    <select id="p-furnish" name="furnishing">
                        <?php foreach (FURNISHING_OPTIONS as $furn): ?>
                            <option value="<?= e($furn) ?>" <?= $form['furnishing'] === $furn ? 'selected' : '' ?>><?= e($furn) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="p-floor">Floor &amp; Minimum Stay</label>
                    <div class="budget-pair">
                        <input id="p-floor" type="text" name="floor" value="<?= e($form['floor']) ?>" placeholder="e.g. 2nd Floor">
                        <input type="text" name="min_stay" value="<?= e($form['min_stay']) ?>" placeholder="e.g. 3 Months" aria-label="Minimum stay">
                    </div>
                </div>
            </div>
            <div class="check-row">
                <label class="checkbox-inline"><input type="checkbox" name="independent" value="1" <?= $form['independent'] ? 'checked' : '' ?>> <span>Independent (separate entry)</span></label>
                <label class="checkbox-inline"><input type="checkbox" name="couple_friendly" value="1" <?= $form['couple_friendly'] ? 'checked' : '' ?>> <span>Couple friendly</span></label>
            </div>

            <h2 class="form-step">2. Amenities &amp; Description</h2>
            <div class="amenities-check-grid">
                <?php foreach (AMENITIES_LIST as $am): ?>
                    <label class="check-pill">
                        <input type="checkbox" name="amenities[]" value="<?= e($am) ?>" <?= in_array($am, $form['amenities'], true) ? 'checked' : '' ?>>
                        <span><?= e($am) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <div class="field">
                <label for="p-desc">Description</label>
                <textarea id="p-desc" name="description" rows="4" placeholder="Room size, bathroom, electricity rate, kitchen access, sunlight, nearby facilities..."><?= e($form['description']) ?></textarea>
            </div>
            <div class="field">
                <label for="p-rules">House Rules (optional)</label>
                <input id="p-rules" type="text" name="house_rules" value="<?= e($form['house_rules']) ?>" placeholder="e.g. No smoking, gate closes 10:30 PM">
            </div>

            <h2 class="form-step">3. Photos &amp; Contact</h2>
            <div class="field">
                <label for="p-photos">Room Photos (JPG/PNG/WEBP – up to 4, max 4 MB each)</label>
                <input id="p-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-max-files="4">
            </div>
            <div class="form-grid-2">
                <div class="field">
                    <label for="p-owner">Owner / Caretaker Name *</label>
                    <input id="p-owner" type="text" name="owner_name" required value="<?= e($form['owner_name']) ?>" autocomplete="name">
                </div>
                <div class="field">
                    <label for="p-phone">Phone / WhatsApp *</label>
                    <input id="p-phone" type="tel" name="owner_phone" required value="<?= e($form['owner_phone']) ?>" placeholder="+91 98XXXXXXXX" autocomplete="tel">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg">Submit Property →</button>
        </form>
    </div>
</section>

<?php require ROOT_DIR . '/includes/footer.php'; ?>
