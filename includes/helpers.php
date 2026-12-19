<?php
/**
 * Security, formatting, URL, SEO, image and upload helpers.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_inr(int|float|string $amount): string
{
    $num = (int) $amount;
    $str = (string) abs($num);
    if (strlen($str) > 3) {
        $last3 = substr($str, -3);
        $rest = substr($str, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $formatted = $rest . ',' . $last3;
    } else {
        $formatted = $str;
    }
    return ($num < 0 ? '-' : '') . '₹' . $formatted;
}

/* ---------------- URLs ---------------- */

function url(string $path = '/'): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return rtrim(BASE_PATH, '/') . '/' . ltrim($path, '/');
}

function site_origin(): string
{
    if (SITE_URL !== '') {
        return rtrim(SITE_URL, '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $host = preg_replace('/[^a-z0-9.\-:\[\]]/i', '', $host) ?: 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host;
}

function absolute_url(string $path = '/'): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return site_origin() . url($path);
}

function asset_url(string $path): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url('/' . ltrim(str_replace('\\', '/', $path), '/'));
}

/** Smaller 640px version for cards when available (thumbs/ subfolder). */
function thumb_path(string $path): string
{
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    if (str_starts_with($clean, 'assets/images/') && !str_contains($clean, '/thumbs/')) {
        $thumb = dirname($clean) . '/thumbs/' . basename($clean);
        if (is_file(ROOT_DIR . '/' . $thumb)) {
            return $thumb;
        }
    }
    return $clean;
}

/** Returns ['width' => int, 'height' => int] for local images (cached), or [] */
function image_dimensions(string $path): array
{
    static $cache = [];
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    if (isset($cache[$clean])) {
        return $cache[$clean];
    }
    $full = ROOT_DIR . '/' . $clean;
    $dims = [];
    if (is_file($full)) {
        $info = @getimagesize($full);
        if ($info) {
            $dims = ['width' => (int) $info[0], 'height' => (int) $info[1]];
        }
    }
    return $cache[$clean] = $dims;
}

function img_dim_attrs(string $path): string
{
    $d = image_dimensions($path);
    return $d ? ' width="' . $d['width'] . '" height="' . $d['height'] . '"' : '';
}

function room_url(array $room): string
{
    $slug = (string) ($room['slug'] ?? $room['id'] ?? '');
    return url('/room/' . rawurlencode($slug) . '/');
}

function landing_url(string $key): string
{
    $page = seo_page($key);
    return $page ? url('/' . $page['slug'] . '/') : url('/rooms/');
}

function locality_key(string $name): ?string
{
    $key = array_search($name, LOCALITIES, true);
    return $key === false ? null : (string) $key;
}

function locality_url(string $name): string
{
    $key = locality_key($name);
    return $key ? landing_url($key) : url('/rooms/?locality=' . rawurlencode($name));
}

function whatsapp_link(string $message = ''): string
{
    $base = 'https://wa.me/' . rawurlencode(WHATSAPP_NUMBER);
    return $message !== '' ? $base . '?text=' . rawurlencode($message) : $base;
}

function tel_link(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}

function sanitize_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = str_replace(['₹', '&'], ['', ' and '], $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    if (strlen($text) > 80) {
        $text = rtrim(substr($text, 0, 80), '-');
        $text = preg_replace('/-[^-]*$/', '', $text) ?: $text;
    }
    return $text !== '' ? $text : 'room-for-rent-varanasi';
}

/* ---------------- Session / CSRF / Flash ---------------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function redirect(string $path, int $status = 302): never
{
    header('Location: ' . $path, true, $status);
    exit;
}

function current_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_admin(): void
{
    if (!current_admin_logged_in()) {
        redirect(url('/admin/login.php'));
    }
}

function is_current_path(string $path): bool
{
    $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    return rtrim($current, '/') === rtrim(url($path), '/');
}

function nav_class(string $path): string
{
    return is_current_path($path) ? 'active' : '';
}

/* ---------------- SEO ---------------- */

/**
 * Default SEO settings. Pages override by setting $seo before including header.php.
 */
function seo_defaults(): array
{
    return [
        'title' => SITE_NAME . ' – ' . SITE_TAGLINE,
        'description' => 'Find verified rooms, single rooms, PGs and flats for rent in Varanasi near BHU, Lanka, Durgakund, Sigra, Mahmoorganj and Pandeypur. Direct owner contact, no hassle.',
        'canonical' => null,
        'robots' => 'index, follow, max-image-preview:large',
        'og_type' => 'website',
        'og_image' => 'assets/images/varanasi-room-rent-hero.jpg',
        'breadcrumbs' => [],
        'schema' => [],
        'preload_image' => null,
    ];
}

function breadcrumb_schema(array $crumbs): array
{
    $items = [];
    foreach (array_values($crumbs) as $i => $crumb) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $crumb[0],
            'item' => absolute_url($crumb[1]),
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}

function faq_schema(array $faqs): array
{
    $entities = [];
    foreach ($faqs as $faq) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

function organization_schema(): array
{
    $org = [
        '@context' => 'https://schema.org',
        '@type' => 'RealEstateAgent',
        '@id' => absolute_url('/') . '#organization',
        'name' => SITE_NAME,
        'url' => absolute_url('/'),
        'logo' => absolute_url('assets/images/logo.svg'),
        'image' => absolute_url('assets/images/varanasi-room-rent-hero.jpg'),
        'description' => 'Room Rent Varanasi offers verified flats, houses, single rooms and PGs for rent across Varanasi (Banaras) with direct call and WhatsApp support.',
        'telephone' => CONTACT_PHONE_RAW,
        'email' => CONTACT_EMAIL,
        'priceRange' => '₹7,000 – ₹55,000 per month',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => OFFICE_STREET,
            'addressLocality' => OFFICE_CITY,
            'addressRegion' => OFFICE_REGION,
            'postalCode' => OFFICE_POSTCODE,
            'addressCountry' => 'IN',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => OFFICE_GEO_LAT,
            'longitude' => OFFICE_GEO_LNG,
        ],
        'areaServed' => [
            '@type' => 'City',
            'name' => 'Varanasi',
        ],
        'openingHours' => 'Mo-Su 09:00-20:00',
    ];
    if (defined('GMB_REVIEW_URL') && GMB_REVIEW_URL !== '') {
        $org['hasMap'] = GMB_REVIEW_URL;
        $org['sameAs'] = [GMB_REVIEW_URL];
    }
    return $org;
}

function homepage_portal_schemas(array $featuredRooms): array
{
    $homeUrl = absolute_url('/');
    $importantPages = [
        ['Browse All Flats, Houses & Rooms', '/rooms/'],
        ['Varanasi Locality & Rent Guide', '/varanasi-areas/'],
        ['Flats for Rent in Shivpur Varanasi', '/flat-for-rent-in-shivpur-varanasi/'],
        ['Rooms for Rent in Pandeypur Varanasi', '/room-for-rent-in-pandeypur-varanasi/'],
        ['Flats for Rent in Pahadiya Varanasi', '/flat-for-rent-in-pahadiya-varanasi/'],
        ['Flats for Rent in Basahi Varanasi', '/flat-for-rent-in-basahi-varanasi/'],
        ['1 BHK Flats for Rent in Varanasi', '/1bhk-flat-for-rent-in-varanasi/'],
        ['2 BHK Flats for Rent in Varanasi', '/2bhk-flat-for-rent-in-varanasi/'],
        ['3 BHK Flats for Rent in Varanasi', '/3bhk-flat-for-rent-in-varanasi/'],
        ['Independent Houses for Rent in Varanasi', '/independent-house-for-rent-in-varanasi/'],
        ['Varanasi Rental Blog & Guides', '/blog/'],
        ['List Your Room or Flat Free', '/post-property/'],
        ['About Room Rent Varanasi', '/about-us/'],
        ['Contact Varanasi Desk', '/contact/'],
        ['Privacy Policy', '/privacy-policy/'],
        ['Listing Disclaimer', '/disclaimer/'],
        ['Terms & Conditions', '/terms-and-conditions/'],
    ];

    $navItems = [];
    $hasParts = [];
    foreach ($importantPages as $i => $item) {
        $u = absolute_url($item[1]);
        $navItems[] = [
            '@type' => 'SiteNavigationElement',
            'position' => $i + 1,
            'name' => $item[0],
            'url' => $u,
        ];
        $hasParts[] = [
            '@type' => 'WebPage',
            'name' => $item[0],
            'url' => $u,
        ];
    }

    return [
        organization_schema(),
        [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $homeUrl . '#website',
            'name' => SITE_NAME,
            'alternateName' => [
                'Room Rent in Varanasi',
                'Flat, House, Room & PG for Rent in Varanasi',
            ],
            'url' => $homeUrl,
            'inLanguage' => 'en-IN',
            'publisher' => ['@id' => $homeUrl . '#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => absolute_url('/rooms/') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            '@id' => $homeUrl . '#webpage',
            'name' => 'Room Rent Varanasi – Flat, House, Room & PG for Rent in Banaras',
            'url' => $homeUrl,
            'description' => 'Find verified flats, independent houses, rooms and PGs for rent in Varanasi across Shivpur, Pandeypur, Pahadiya, Basahi, Taktakpur and Bhojubeer.',
            'isPartOf' => ['@id' => $homeUrl . '#website'],
            'about' => ['@id' => $homeUrl . '#organization'],
            'hasPart' => $hasParts,
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Essential Pages – Room Rent Varanasi',
            'numberOfItems' => count($navItems),
            'itemListElement' => $navItems,
        ],
        item_list_schema($featuredRooms, 'Featured Flats, Houses & Rooms for Rent in Varanasi'),
    ];
}

function room_schema(array $room): array
{
    $type = (string) ($room['property_type'] ?? '');
    $schemaType = str_contains($type, 'BHK') ? 'Apartment' : 'Room';
    $images = array_map(static fn($p) => absolute_url(asset_url($p)), $room['images'] ?? []);
    $amenities = array_map(static fn($a) => [
        '@type' => 'LocationFeatureSpecification',
        'name' => $a,
        'value' => true,
    ], $room['amenities'] ?? []);

    $accommodation = [
        '@type' => $schemaType,
        'name' => $room['title'] ?? '',
        'description' => $room['description'] ?? '',
        'image' => $images,
        'url' => absolute_url(room_url($room)),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $room['landmark'] ?? '',
            'addressLocality' => ($room['locality'] ?? '') . ', Varanasi',
            'addressRegion' => 'Uttar Pradesh',
            'addressCountry' => 'IN',
        ],
        'amenityFeature' => $amenities,
    ];
    if (!empty($room['area_sqft'])) {
        $accommodation['floorSize'] = [
            '@type' => 'QuantitativeValue',
            'value' => (int) $room['area_sqft'],
            'unitCode' => 'FTK',
        ];
    }
    if (preg_match('/(\d)\s*BHK/', $type, $m)) {
        $accommodation['numberOfRooms'] = (int) $m[1];
    }

    return [
        '@context' => 'https://schema.org',
        '@type' => 'Offer',
        'name' => ($room['title'] ?? 'Room') . ' for rent',
        'url' => absolute_url(room_url($room)),
        'price' => (int) ($room['rent'] ?? 0),
        'priceCurrency' => 'INR',
        'businessFunction' => 'http://purl.org/goodrelations/v1#LeaseOut',
        'availability' => ($room['availability'] ?? 'Available') === 'Available'
            ? 'https://schema.org/InStock'
            : 'https://schema.org/SoldOut',
        'priceSpecification' => [
            '@type' => 'UnitPriceSpecification',
            'price' => (int) ($room['rent'] ?? 0),
            'priceCurrency' => 'INR',
            'unitText' => 'MONTH',
        ],
        'seller' => ['@id' => absolute_url('/') . '#organization'],
        'itemOffered' => $accommodation,
    ];
}

function item_list_schema(array $rooms, string $name): array
{
    $items = [];
    foreach (array_values($rooms) as $i => $room) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'url' => absolute_url(room_url($room)),
            'name' => $room['title'] ?? '',
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => $name,
        'numberOfItems' => count($items),
        'itemListElement' => $items,
    ];
}

function json_ld(array $data): string
{
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
    return '<script type="application/ld+json">' . $json . '</script>';
}

function truncate_text(string $text, int $max = 155): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text) ?? '');
    if (mb_strlen($text) <= $max) {
        return $text;
    }
    $cut = mb_substr($text, 0, $max - 1);
    $cut = preg_replace('/\s+\S*$/u', '', $cut) ?: $cut;
    return rtrim($cut, " ,.;:-") . '…';
}

/* ---------------- Uploads ---------------- */

/**
 * Validates and stores uploaded images safely inside uploads/.
 * Returns ['paths' => ['uploads/room_xxx.jpg'], 'errors' => []].
 */
function handle_image_uploads(string $inputName, int $maxFiles = 4, int $maxSizeBytes = 4194304): array
{
    if (empty($_FILES[$inputName]) || !is_array($_FILES[$inputName]['name'])) {
        return ['paths' => [], 'errors' => []];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $paths = [];
    $errors = [];
    $count = min(count($_FILES[$inputName]['name']), $maxFiles);

    for ($i = 0; $i < $count; $i++) {
        $err = $_FILES[$inputName]['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        if ($err === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($err !== UPLOAD_ERR_OK) {
            $errors[] = 'One of the uploaded images failed to upload (code ' . (int) $err . ').';
            continue;
        }

        $tmp = $_FILES[$inputName]['tmp_name'][$i] ?? '';
        $size = (int) ($_FILES[$inputName]['size'][$i] ?? 0);
        $origName = (string) ($_FILES[$inputName]['name'][$i] ?? 'image');

        if ($size <= 0 || $size > $maxSizeBytes) {
            $errors[] = $origName . ' exceeds the 4 MB image size limit.';
            continue;
        }

        $info = @getimagesize($tmp);
        $mime = $info['mime'] ?? '';
        if (!$info || !isset($allowedMime[$mime])) {
            $errors[] = $origName . ' must be a valid JPG, PNG, or WEBP image.';
            continue;
        }

        $base = sanitize_slug(pathinfo($origName, PATHINFO_FILENAME));
        $filename = $base . '-varanasi-' . bin2hex(random_bytes(3)) . '.' . $allowedMime[$mime];
        $dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename;

        if (move_uploaded_file($tmp, $dest)) {
            $paths[] = 'uploads/' . $filename;
        } else {
            $errors[] = 'Could not save uploaded image ' . $origName . '.';
        }
    }

    return ['paths' => $paths, 'errors' => $errors];
}
