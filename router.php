<?php
/**
 * Router for PHP built-in server:
 *   php -S 127.0.0.1:8000 router.php
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$decodedPath = rawurldecode($uriPath);

// Block sensitive directories and internal PHP files from direct browser access
if (preg_match('#^/(data|includes)(/|$)#i', $decodedPath)
    || preg_match('#^/(config\.php|router\.php|Dockerfile|render\.yaml|\.htaccess|\.gitignore)$#i', $decodedPath)
    || preg_match('#\.(json|md)$#i', $decodedPath)
) {
    http_response_code(403);
    exit('403 Forbidden');
}

$fullPath = realpath(__DIR__ . $decodedPath);
$rootReal = realpath(__DIR__);

if ($fullPath && $rootReal && str_starts_with($fullPath, $rootReal) && is_file($fullPath)) {
    // Prevent executing PHP files uploaded inside uploads/
    if (preg_match('#^/uploads/.*\.php$#i', $decodedPath)) {
        http_response_code(403);
        exit('403 Forbidden');
    }
    if (str_ends_with(strtolower($fullPath), '.php')) {
        require $fullPath;
        return true;
    }
    return false; // Let PHP built-in server serve static assets
}

if ($decodedPath === '/' || $decodedPath === '') {
    require __DIR__ . '/index.php';
    return true;
}

if ($decodedPath === '/admin' || $decodedPath === '/admin/') {
    require __DIR__ . '/admin/index.php';
    return true;
}

http_response_code(404);
require __DIR__ . '/index.php';
