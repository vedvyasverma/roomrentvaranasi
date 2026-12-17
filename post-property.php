<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/storage.php';

$errors = [];
$form = [
    'title' => '',
    'locality' => 'BHU Lanka',
    'landmark' => '',
    'property_type' => 'Single Room',
    'tenant_type' => 'Students (Boys)',
    'rent' => '',
    'deposit' => '',
    'furnishing' => 'Semi-Furnished',
    'floor' => '',
    'min_stay' => '3 Months',
    'owner_name' => '',
    'owner_phone' => '',
    'amenities' => ['Wi-Fi', 'RO Water'],
    'description' => '',
    'house_rules' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Security token expired. Please try submitting again.';
    } else {
        $form['title'] = trim((string) ($_POST['title'] ?? ''));
        $form['locality'] = trim((string) ($_POST['locality'] ?? ''));
        $form['landmark'] = trim((string) ($_POST['landmark'] ?? ''));
        $form['property_type'] = trim((string) ($_POST['property_type'] ?? ''));
        $form['tenant_type'] = trim((string) ($_POST['tenant_type'] ?? 'All Tenants'));
        $form['rent'] = trim((string) ($_POST['rent'] ?? ''));
        $form['deposit'] = trim((string) ($_POST['deposit'] ?? ''));
        $form['furnishing'] = trim((string) ($_POST['furnishing'] ?? 'Semi-Furnished'));
        $form['floor'] = trim((string) ($_POST['floor'] ?? ''));
        $form['min_stay'] = trim((string) ($_POST['min_stay'] ?? '3 Months'));
        $form['owner_name'] = trim((string) ($_POST['owner_name'] ?? ''));
        $form['owner_phone'] = trim((string) ($_POST['owner_phone'] ?? ''));
        $form['amenities'] = array_values(array_intersect(AMENITIES_LIST, (array) ($_POST['amenities'] ?? [])));
        $form['description'] = trim((string) ($_POST['description'] ?? ''));
        $form['house_rules'] = trim((string) ($_POST['house_rules'] ?? ''));

        if (mb_strlen($form['title']) < 5) {
            $errors[] = 'Please enter a descriptive property title (at least 5 characters).';
        }
        if (!array_key_exists($form['locality'], VARANASI_LOCALITIES)) {
            $errors[] = 'Please select a valid Varanasi locality.';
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

        $uploadResult = handle_image_uploads('photos', 4);
        if (!empty($uploadResult['errors'])) {
            $errors = array_merge($errors, $uploadResult['errors']);
        }

        if (empty($errors)) {
            $images = !empty($uploadResult['paths'])
                ? $uploadResult['paths']
                : ['assets/images/room-bhu-lanka.jpg'];

            add_submission([
                'title' => $form['title'],
                'locality' => $form['locality'],
                'landmark' => $form['landmark'],
                'property_type' => $form['property_type'],
                'tenant_type' => $form['tenant_type'],
                'rent' => (int) $form['rent'],
                'deposit' => $form['deposit'] !== '' ? (int) $form['deposit'] : (int) $form['rent'],
                'furnishing' => $form['furnishing'],
                'floor' => $form['floor'] ?: '1st Floor',
                'min_stay' => $form['min_stay'] ?: '3 Months',
                'owner_name' => $form['owner_name'],
                'owner_phone' => $form['owner_phone'],
                'amenities' => $form['amenities'],
                'images' => $images,
                'description' => $form['description'] ?: 'Clean rental property in ' . $form['locality'] . ', Varanasi.',
                'house_rules' => $form['house_rules'] ?: 'Valid Aadhaar / ID verification required at move-in.',
            ]);

            set_flash('success', 'Thank you! Your property has been submitted for review and will go live right after admin approval.');
            redirect('post-property.php');
        }
    }
}

$pageTitle = 'List Your Room, PG or Flat Free — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <h1>List Your Room, PG, or Flat in Varanasi (Free)</h1>
        <p>Submit your property details and photos in 2 minutes. After a quick check in the Admin Panel, your listing goes live to tenants across Varanasi.</p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width: 880px;">
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <div>
                    <?php foreach ($errors as $err): ?>
                        <div>• <?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="post-property.php" enctype="multipart/form-data" class="form-card filter-stack">
            <?= csrf_field() ?>

            <h3>1. Property Details</h3>
            <div class="field">
                <label for="p-title">Listing Title *</label>
                <input id="p-title" type="text" name="title" required value="<?= e($form['title']) ?>" placeholder="e.g. Furnished Single Room with AC near BHU Lanka Gate">
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="p-locality">Varanasi Locality *</label>
                    <select id="p-locality" name="locality" required>
                        <?php foreach (VARANASI_LOCALITIES as $locName => $meta): ?>
                            <option value="<?= e($locName) ?>" <?= $form['locality'] === $locName ? 'selected' : '' ?>><?= e($locName) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="p-landmark">Nearby Landmark / Colony</label>
                    <input id="p-landmark" type="text" name="landmark" value="<?= e($form['landmark']) ?>" placeholder="e.g. 300m from Ravidas Gate, Saket Nagar">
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
                    <input id="p-deposit" type="number" name="deposit" min="0" step="100" value="<?= e($form['deposit']) ?>" placeholder="Leave blank if same as 1 month rent">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="p-furnish">Furnishing Status</label>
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
                        <input type="text" name="min_stay" value="<?= e($form['min_stay']) ?>" placeholder="e.g. 3 Months">
                    </div>
                </div>
            </div>

            <h3 style="margin-top:10px;">2. Amenities &amp; Description</h3>
            <div class="amenities-check-grid">
                <?php foreach (AMENITIES_LIST as $am): ?>
                    <label class="check-pill">
                        <input type="checkbox" name="amenities[]" value="<?= e($am) ?>" <?= in_array($am, $form['amenities'], true) ? 'checked' : '' ?>>
                        <span><?= e($am) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <div class="field">
                <label for="p-desc">Room / Flat Description</label>
                <textarea id="p-desc" name="description" rows="4" placeholder="Describe room size, bathroom type, electricity sub-meter, kitchen access, sunlight, and nearby facilities..."><?= e($form['description']) ?></textarea>
            </div>

            <div class="field">
                <label for="p-rules">House Rules (Optional)</label>
                <input id="p-rules" type="text" name="house_rules" value="<?= e($form['house_rules']) ?>" placeholder="e.g. No smoking, gate closes at 10:30 PM, ID verification mandatory">
            </div>

            <h3 style="margin-top:10px;">3. Photos &amp; Owner Contact</h3>
            <div class="field">
                <label for="p-photos">Upload Room Photos (JPG, PNG, WEBP — max 4 images, 4 MB each)</label>
                <input id="p-photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple data-max-files="4">
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="p-owner">Owner / Caretaker Name *</label>
                    <input id="p-owner" type="text" name="owner_name" required value="<?= e($form['owner_name']) ?>" placeholder="e.g. Rameshwar Dubey">
                </div>
                <div class="field">
                    <label for="p-phone">Owner Phone / WhatsApp *</label>
                    <input id="p-phone" type="tel" name="owner_phone" required value="<?= e($form['owner_phone']) ?>" placeholder="+91 98XXXXXXXX">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Submit Property for Approval →</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
