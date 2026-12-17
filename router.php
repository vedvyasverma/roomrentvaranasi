<?php
/**
 * Router for PHP's built-in server (local dev / simple hosting):
 *   php -S 127.0.0.1:8000 router.php
 * Apache uses .htaccess for the same rules.
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$decodedPath = rawurldecode($uriPath);

// Block sensitive directories and internal files
if (preg_match('#^/(data|includes|pages)(/|$)#i', $decodedPath)
    || preg_match('#^/(config\.php|router\.php|Dockerfile|render\.yaml|\.htaccess|\.gitignore|README\.md)$#i', $decodedPath)
    || preg_match('#^/\.git#i', $decodedPath)
    || preg_match('#^/uploads/.*\.(php|phtml|phar)$#i', $decodedPath)
) {
    http_response_code(403);
    exit('403 Forbidden');
}

$fullPath = realpath(__DIR__ . $decodedPath);
$rootReal = realpath(__DIR__);

if ($fullPath && $rootReal && str_starts_with($fullPath, $rootReal) && is_file($fullPath)) {
    // Admin PHP files run directly; root index.php is the front controller
    if (preg_match('#^/admin/[a-z0-9_-]+\.php$#i', $decodedPath)) {
        require $fullPath;
        return true;
    }
    if (!str_ends_with(strtolower($fullPath), '.php')) {
        return false; // static assets served by the built-in server
    }
}

if ($decodedPath === '/admin') {
    header('Location: /admin/', true, 301);
    return true;
}
if ($decodedPath === '/admin/') {
    require __DIR__ . '/admin/index.php';
    return true;
}

require __DIR__ . '/index.php';
return true;
