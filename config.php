<?php
/**
 * Central configuration for Room Rent Varanasi.
 * Update your brand contact details, WhatsApp number, domain, and admin credentials here.
 */

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

define('SITE_NAME', 'Room Rent Varanasi');
define('SITE_TAGLINE', 'Verified Rooms, PGs & Flats for Rent in Varanasi');

// Your live domain WITHOUT trailing slash, e.g. 'https://roomrentvaranasi.com'.
// Used for canonical URLs, sitemap.xml and Open Graph tags. Leave '' to auto-detect from the request.
define('SITE_URL', '');

// If the site lives in a sub-folder (e.g. https://example.com/rooms), set '/rooms'. Otherwise keep ''.
define('BASE_PATH', '');

// Demo contact details — replace with your real phone, WhatsApp, and email anytime.
define('CONTACT_PHONE_DISPLAY', '+91 98390 00108');
define('CONTACT_PHONE_RAW', '+919839000108');
define('WHATSAPP_NUMBER', '919839000108'); // Digits only with country code, no '+'
define('CONTACT_EMAIL', 'hello@roomrentvaranasi.example');
define('OFFICE_STREET', 'Near BHU Lanka Gate, Lanka');
define('OFFICE_CITY', 'Varanasi');
define('OFFICE_REGION', 'Uttar Pradesh');
define('OFFICE_POSTCODE', '221005');
define('OFFICE_ADDRESS', OFFICE_STREET . ', ' . OFFICE_CITY . ', ' . OFFICE_REGION . ' ' . OFFICE_POSTCODE);
define('OFFICE_HOURS', 'Mon - Sun: 9:00 AM - 8:00 PM');
define('OFFICE_GEO_LAT', '25.2770');
define('OFFICE_GEO_LNG', '82.9990');

// Paths
define('ROOT_DIR', __DIR__);
define('DATA_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'data');
define('UPLOAD_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'uploads');

// Demo Admin Credentials — CHANGE THIS PASSWORD before deploying publicly!
// Default demo login: username = "admin", password = "Varanasi@2026"
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', '$2y$10$v/WcKIOk3Tb2JP8AJgvJpeYDLd.dtXjv4fZdN7ACpWJaioXAtUlUS'); // Varanasi@2026

// Varanasi localities: URL key => display name. Each one gets its own SEO landing page
// (content lives in includes/seo/localities-*.php).
define('LOCALITIES', [
    'lanka' => 'Lanka',
    'assi-ghat' => 'Assi Ghat',
    'durgakund' => 'Durgakund',
    'bhelupur' => 'Bhelupur',
    'sigra' => 'Sigra',
    'mahmoorganj' => 'Mahmoorganj',
    'ravindrapuri' => 'Ravindrapuri',
    'sunderpur' => 'Sunderpur',
    'pandeypur' => 'Pandeypur',
    'bhojubeer' => 'Bhojubeer',
    'sarnath' => 'Sarnath',
    'nadesar' => 'Nadesar',
    'cantt' => 'Cantt',
    'dlw' => 'DLW',
    'chetganj' => 'Chetganj',
    'ramnagar' => 'Ramnagar',
]);

define('PROPERTY_TYPES', [
    'Single Room',
    'PG / Shared Room',
    'Studio Room',
    '1 BHK Flat',
    '2 BHK Flat',
    '3 BHK Flat',
]);

define('TENANT_TYPES', [
    'All Tenants',
    'Students (Boys)',
    'Students (Girls)',
    'Family',
    'Working Professionals',
]);

define('FURNISHING_OPTIONS', [
    'Fully Furnished',
    'Semi-Furnished',
    'Unfurnished',
]);

define('AMENITIES_LIST', [
    'Wi-Fi',
    'AC',
    'Attached Bath',
    'Kitchen / Cooking',
    'RO Water',
    'Power Backup',
    'Bike/Car Parking',
    'Meals Included',
    'CCTV Security',
    'Study Table',
    'Geyser',
    'Balcony',
]);
