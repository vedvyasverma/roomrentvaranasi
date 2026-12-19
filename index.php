<?php
/**
 * Front controller — clean, SEO-friendly URLs.
 *
 *   /                                      Home
 *   /rooms/                                Browse & filter all rooms
 *   /room/{listing-slug}/                  Room / flat detail
 *   /varanasi-areas/                       Area & rent guide
 *   /{landing-slug}/                       Locality + intent landing pages
 *                                          e.g. /room-for-rent-in-lanka-varanasi/
 *   /post-property/  /contact/  /about-us/
 *   /sitemap.xml  /robots.txt
 */

require_once __DIR__ . '/includes/bootstrap.php';

$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = rawurldecode(parse_url($requestUri, PHP_URL_PATH) ?: '/');
$query = (string) (parse_url($requestUri, PHP_URL_QUERY) ?? '');

// Strip optional sub-folder base path
$base = rtrim(BASE_PATH, '/');
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base)) ?: '/';
}

/* ---------- Legacy .php URLs → 301 to clean URLs ---------- */
$legacy = [
    '/index.php' => '/',
    '/listings.php' => '/rooms/',
    '/areas.php' => '/varanasi-areas/',
    '/post-property.php' => '/post-property/',
    '/contact.php' => '/contact/',
];
if ($path === '/room.php') {
    $old = isset($_GET['id']) ? find_listing((string) $_GET['id']) : null;
    redirect($old ? room_url($old) : url('/rooms/'), 301);
}
if (isset($legacy[$path])) {
    if ($path === '/listings.php' && !empty($_GET['locality']) && ($k = locality_key(normalize_locality((string) $_GET['locality'])))) {
        redirect(landing_url($k), 301);
    }
    $target = url($legacy[$path]);
    if ($path === '/listings.php' && $query !== '') {
        $target .= '?' . $query;
    }
    redirect($target, 301);
}

/* ---------- Static-ish endpoints ---------- */
if ($path === '/sitemap.xml') {
    require __DIR__ . '/pages/sitemap.php';
    exit;
}
if ($path === '/robots.txt') {
    require __DIR__ . '/pages/robots.php';
    exit;
}
if ($path === '/llms.txt') {
    require __DIR__ . '/pages/llms.php';
    exit;
}

/* ---------- Canonical URL hygiene: lowercase + trailing slash ---------- */
if ($path !== '/') {
    $normalized = strtolower($path);
    if (!str_ends_with($normalized, '/')) {
        $normalized .= '/';
    }
    $normalized = preg_replace('#/+#', '/', $normalized);
    if ($normalized !== $path) {
        redirect(url($normalized) . ($query !== '' ? '?' . $query : ''), 301);
    }
}

/* ---------- Routes ---------- */
$routes = [
    '/' => 'home.php',
    '/rooms/' => 'rooms.php',
    '/varanasi-areas/' => 'areas.php',
    '/blog/' => 'blog.php',
    '/post-property/' => 'post-property.php',
    '/contact/' => 'contact.php',
    '/about-us/' => 'about.php',
    '/privacy-policy/' => 'privacy-policy.php',
    '/disclaimer/' => 'disclaimer.php',
    '/terms-and-conditions/' => 'terms.php',
];

if (isset($routes[$path])) {
    require __DIR__ . '/pages/' . $routes[$path];
    exit;
}

if (preg_match('#^/blog/([a-z0-9-]+)/$#', $path, $m)) {
    $post = blog_post_by_slug($m[1]);
    if ($post) {
        require __DIR__ . '/pages/post.php';
        exit;
    }
}

if (preg_match('#^/room/([a-z0-9-]+)/$#', $path, $m)) {
    $room = find_listing_by_slug($m[1]);
    if ($room) {
        require __DIR__ . '/pages/room.php';
        exit;
    }
}

if (preg_match('#^/([a-z0-9-]+)/$#', $path, $m)) {
    $landing = seo_page_by_slug($m[1]);
    if ($landing) {
        require __DIR__ . '/pages/landing.php';
        exit;
    }
}

require __DIR__ . '/pages/404.php';
