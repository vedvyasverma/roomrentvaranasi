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

// Business contact details (Dwivedi Infra Realty)
define('CONTACT_PHONE_DISPLAY', '+91 88373 96279');
define('CONTACT_PHONE_RAW', '+918837396279');
define('WHATSAPP_NUMBER', '918837396279'); // Digits only with country code, no '+'
define('CONTACT_EMAIL', 'hello@roomrentvaranasi.example');
define('OFFICE_STREET', 'Shivpur – Bhojubeer Road');
define('OFFICE_CITY', 'Varanasi');
define('OFFICE_REGION', 'Uttar Pradesh');
define('OFFICE_POSTCODE', '221003');
define('OFFICE_ADDRESS', OFFICE_STREET . ', ' . OFFICE_CITY . ', ' . OFFICE_REGION . ' ' . OFFICE_POSTCODE);
define('OFFICE_HOURS', 'Mon - Sun: 9:00 AM - 8:00 PM');
define('OFFICE_GEO_LAT', '25.2770');
define('OFFICE_GEO_LNG', '82.9990');
define('GMB_REVIEW_URL', 'https://share.google/ONHSrKbuK4qGXbauM');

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
    'shivpur' => 'Shivpur',
    'pandeypur' => 'Pandeypur',
    'pahadiya' => 'Pahadiya',
    'basahi' => 'Basahi',
    'taktakpur' => 'Taktakpur',
    'bhojubeer' => 'Bhojubeer',
    'ardali-bazar' => 'Ardali Bazar',
    'chandmari' => 'Chandmari',
    'kachahari' => 'Kachahari',
    'sarnath' => 'Sarnath',
    'lanka' => 'Lanka',
    'assi-ghat' => 'Assi Ghat',
    'durgakund' => 'Durgakund',
    'bhelupur' => 'Bhelupur',
    'sigra' => 'Sigra',
    'mahmoorganj' => 'Mahmoorganj',
    'ravindrapuri' => 'Ravindrapuri',
    'sunderpur' => 'Sunderpur',
    'nadesar' => 'Nadesar',
    'cantt' => 'Cantt',
    'dlw' => 'DLW',
    'chetganj' => 'Chetganj',
    'ramnagar' => 'Ramnagar',
]);

define('PROPERTY_TYPES', [
    '1 BHK Flat',
    '2 BHK Flat',
    '3 BHK Flat',
    '4 BHK Flat',
    '2 RK Flat',
    'Independent House',
    'Flat',
    'Single Room',
    'PG / Shared Room',
    'Studio Room',
]);

define('TENANT_TYPES', [
    'All Tenants',
    'Family',
    'Working Professionals',
    'Students (Boys)',
    'Students (Girls)',
]);

define('FURNISHING_OPTIONS', [
    'Fully Furnished',
    'Semi-Furnished',
    'Unfurnished',
    'Not Specified',
]);

define('AMENITIES_LIST', [
    'AC',
    'Bike/Car Parking',
    'Lift',
    'Gym',
    'Modular Kitchen',
    'Fridge',
    'Washing Machine',
    'TV',
    'Bed / Furniture',
    'Wardrobe',
    'Geyser',
    'RO Water',
    'Balcony',
    'Wi-Fi',
    'Attached Bath',
    'Kitchen / Cooking',
    'Power Backup',
    'Meals Included',
    'CCTV Security',
    'Study Table',
]);
