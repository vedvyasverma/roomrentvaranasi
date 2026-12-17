<?php
/**
 * Central configuration for Room Rent Varanasi.
 * Update your brand contact details, WhatsApp number, and admin credentials here.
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

define('SITE_NAME', 'Room Rent Varanasi');
define('SITE_TAGLINE', 'Verified Rooms, PGs & Flats in Kashi');
define('SITE_URL', ''); // Optional: e.g. 'https://roomrentvaranasi.com'

// Demo contact details — replace with your real phone, WhatsApp, and email anytime.
define('CONTACT_PHONE_DISPLAY', '+91 98390 00108');
define('CONTACT_PHONE_RAW', '+919839000108');
define('WHATSAPP_NUMBER', '919839000108'); // Digits only with country code, no '+'
define('CONTACT_EMAIL', 'hello@roomrentvaranasi.example');
define('OFFICE_ADDRESS', 'Near BHU Lanka Gate, Lanka, Varanasi, Uttar Pradesh 221005');
define('OFFICE_HOURS', 'Mon - Sun: 9:00 AM - 8:00 PM');

// Paths
define('ROOT_DIR', __DIR__);
define('DATA_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'data');
define('UPLOAD_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'uploads');

// Demo Admin Credentials — CHANGE THIS PASSWORD before deploying publicly!
// Default demo login: username = "admin", password = "Varanasi@2026"
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', '$2y$10$v/WcKIOk3Tb2JP8AJgvJpeYDLd.dtXjv4fZdN7ACpWJaioXAtUlUS'); // Varanasi@2026

// Popular Varanasi Localities with metadata for filters & Area Guide
define('VARANASI_LOCALITIES', [
    'BHU Lanka' => [
        'badge' => 'Student Hub',
        'avg_rent' => '₹4,500 - ₹11,000',
        'best_for' => 'BHU & IIT-BHU Students',
        'landmarks' => 'BHU Main Gate, Vishwanath Temple (BHU), Lanka Crossing',
        'description' => 'Varanasi\'s liveliest student neighborhood with walkable access to BHU campus, coaching centers, tiffin services, libraries, and 24x7 medical stores.'
    ],
    'Assi Ghat' => [
        'badge' => 'Riverside & Peaceful',
        'avg_rent' => '₹6,000 - ₹16,000',
        'best_for' => 'Students, Researchers & Remote Workers',
        'landmarks' => 'Assi Ghat, Tulsi Ghat, Ravidas Gate',
        'description' => 'Cultural riverside locality offering calm lanes, cafes, morning Ganga walks, and boutique studio rooms just minutes from BHU and Ravidas Gate.'
    ],
    'Durgakund' => [
        'badge' => 'Coaching & Safe PGs',
        'avg_rent' => '₹4,800 - ₹12,500',
        'best_for' => 'Girls & Boys PGs, NEET/JEE Aspirants',
        'landmarks' => 'Durga Mandir, Sankat Mochan Road, Kabir Nagar',
        'description' => 'Well-connected residential pocket between Lanka and Bhelupur, famous for disciplined girls/boys hostels, coaching hubs, and quiet tree-lined lanes.'
    ],
    'Sigra' => [
        'badge' => 'City Center',
        'avg_rent' => '₹6,500 - ₹18,000',
        'best_for' => 'Working Professionals & Families',
        'landmarks' => 'IP Mall Sigra, Shaheed Udyan, Rathyatra Crossing',
        'description' => 'Prime commercial-residential heart of Varanasi with modern 1 BHK and 2 BHK apartments, shopping malls, hospitals, and easy auto connectivity.'
    ],
    'Mahmoorganj' => [
        'badge' => 'Family Preferred',
        'avg_rent' => '₹8,000 - ₹22,000',
        'best_for' => 'Families & Corporate Tenants',
        'landmarks' => 'Mahmoorganj Crossing, Akashwani, Manduadih Station',
        'description' => 'Spacious independent houses and gated 2-3 BHK flats with wide roads, parking, reliable water/power backup, and quick access to Banaras Station.'
    ],
    'Ravindrapuri' => [
        'badge' => 'Posh & Quiet',
        'avg_rent' => '₹7,500 - ₹20,000',
        'best_for' => 'BHU Faculty, Doctors & Families',
        'landmarks' => 'Ravindrapuri Extension, Padmashri Chauraha, Apex Hospital',
        'description' => 'Upscale, clean residential colony adjacent to Bhelupur and Assi with quiet parks, top hospitals, cafes, and well-maintained furnished flats.'
    ],
    'Cantt / Nadesar' => [
        'badge' => 'Transit Hub',
        'avg_rent' => '₹6,000 - ₹16,500',
        'best_for' => 'Railway/Govt Staff & Commuters',
        'landmarks' => 'Varanasi Junction (Cantt), JHV Mall, Mint House',
        'description' => 'Ideal for daily commuters and working professionals needing direct access to Varanasi Cantt Railway Station, Airport highway, and business offices.'
    ],
    'Sarnath' => [
        'badge' => 'Green & Calm',
        'avg_rent' => '₹4,500 - ₹12,000',
        'best_for' => 'Families, Scholars & Peace Seekers',
        'landmarks' => 'Dhamek Stupa, Sarnath Museum, Ring Road',
        'description' => 'Serene, pollution-free heritage zone with affordable spacious rooms, independent portions, and green surroundings away from city traffic.'
    ],
    'Pandeypur' => [
        'badge' => 'Budget Friendly',
        'avg_rent' => '₹3,800 - ₹10,000',
        'best_for' => 'Students & Budget Families',
        'landmarks' => 'Pandeypur Chauraha, Pahadia Mandi, Police Line',
        'description' => 'High-value budget rental area on the northern side with good connectivity to Cantt, Sarnath, and Bhojubeer.'
    ],
    'Godowlia / Bhelupur' => [
        'badge' => 'Old Kashi Charm',
        'avg_rent' => '₹5,500 - ₹14,000',
        'best_for' => 'Bachelors, Traders & Heritage Lovers',
        'landmarks' => 'Bhelupur Crossing, Dashashwamedh Road, Kashi Vishwanath Corridor',
        'description' => 'Vibrant central Varanasi area close to markets, heritage ghats, and city landmarks with convenient single rooms and small flats.'
    ],
]);

define('PROPERTY_TYPES', [
    'Single Room',
    'PG / Shared Room',
    '1 BHK Flat',
    '2 BHK Flat',
    '3 BHK Flat',
    'Studio Room',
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
