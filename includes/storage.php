<?php
/**
 * Thread-safe JSON flat-file storage with automatic seed initialization.
 * Works out of the box on PHP 8+ without requiring MySQL or SQLite extensions.
 */

require_once __DIR__ . '/seed.php';

function ensure_data_dir(): void
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
}

function json_read_file(string $filename, ?callable $fallback = null): array
{
    ensure_data_dir();
    $path = DATA_DIR . DIRECTORY_SEPARATOR . $filename;

    if (!file_exists($path)) {
        $initial = $fallback ? $fallback() : [];
        json_write_file($filename, $initial);
        return $initial;
    }

    $fp = fopen($path, 'rb');
    if (!$fp) {
        return $fallback ? $fallback() : [];
    }

    flock($fp, LOCK_SH);
    $contents = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if ($contents === false || trim($contents) === '') {
        return $fallback ? $fallback() : [];
    }

    $decoded = json_decode($contents, true);
    return is_array($decoded) ? $decoded : [];
}

function json_write_file(string $filename, array $data): bool
{
    ensure_data_dir();
    $path = DATA_DIR . DIRECTORY_SEPARATOR . $filename;
    $tmp = $path . '.tmp.' . bin2hex(random_bytes(4));

    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    $fp = fopen($tmp, 'wb');
    if (!$fp) {
        return false;
    }

    flock($fp, LOCK_EX);
    $written = fwrite($fp, $json);
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if ($written === false) {
        @unlink($tmp);
        return false;
    }

    if (file_exists($path)) {
        @unlink($path);
    }
    return rename($tmp, $path);
}

/* ---------------- LISTINGS ---------------- */

/** Maps older locality names to the current canonical names. */
function normalize_locality(string $name): string
{
    $legacy = [
        'BHU Lanka' => 'Lanka',
        'Cantt / Nadesar' => 'Cantt',
        'Godowlia / Bhelupur' => 'Bhelupur',
    ];
    return $legacy[$name] ?? $name;
}

function unique_listing_slug(string $base, array $listings, string $excludeId = ''): string
{
    $base = sanitize_slug($base);
    $taken = [];
    foreach ($listings as $l) {
        if (($l['id'] ?? '') !== $excludeId) {
            $taken[$l['slug'] ?? ''] = true;
        }
    }
    $slug = $base;
    $i = 2;
    while (isset($taken[$slug])) {
        $slug = $base . '-' . $i++;
    }
    return $slug;
}

function get_all_listings(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $items = json_read_file('listings.json', 'get_seed_listings');

    // Self-healing migration: ensure every listing has a unique slug + canonical locality.
    $changed = false;
    foreach ($items as $i => $item) {
        $loc = normalize_locality((string) ($item['locality'] ?? ''));
        if ($loc !== ($item['locality'] ?? '')) {
            $items[$i]['locality'] = $loc;
            $changed = true;
        }
        if (empty($item['slug'])) {
            $items[$i]['slug'] = unique_listing_slug(
                ($item['title'] ?? 'room') . ' ' . $loc . ' varanasi',
                $items,
                (string) ($item['id'] ?? '')
            );
            $changed = true;
        }
        $items[$i]['couple_friendly'] = !empty($item['couple_friendly']);
        $items[$i]['independent'] = !empty($item['independent']);
    }
    if ($changed) {
        json_write_file('listings.json', array_values($items));
    }

    usort($items, static fn(array $a, array $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return $cache = $items;
}

function save_all_listings(array $listings): bool
{
    return json_write_file('listings.json', array_values($listings));
}

function find_listing(string $id): ?array
{
    foreach (get_all_listings() as $item) {
        if (($item['id'] ?? '') === $id) {
            return $item;
        }
    }
    return null;
}

function find_listing_by_slug(string $slug): ?array
{
    foreach (get_all_listings() as $item) {
        if (($item['slug'] ?? '') === $slug) {
            return $item;
        }
    }
    return null;
}

function filter_listings(array $filters): array
{
    $listings = get_all_listings();

    $q = strtolower(trim((string) ($filters['q'] ?? '')));
    $locality = trim((string) ($filters['locality'] ?? ''));
    $type = trim((string) ($filters['type'] ?? ''));
    $tenant = trim((string) ($filters['tenant'] ?? ''));
    $furnishing = trim((string) ($filters['furnishing'] ?? ''));
    $minRent = (int) ($filters['min_rent'] ?? 0);
    $maxRent = (int) ($filters['max_rent'] ?? 0);
    $amenity = trim((string) ($filters['amenity'] ?? ''));
    $verifiedOnly = !empty($filters['verified']);
    $sort = trim((string) ($filters['sort'] ?? 'newest'));

    $filtered = array_filter($listings, static function (array $item) use (
        $q, $locality, $type, $tenant, $furnishing, $minRent, $maxRent, $amenity, $verifiedOnly
    ): bool {
        if (($item['availability'] ?? 'Available') !== 'Available') {
            return false;
        }
        if ($locality !== '' && strcasecmp((string) ($item['locality'] ?? ''), $locality) !== 0) {
            return false;
        }
        if ($type !== '' && strcasecmp((string) ($item['property_type'] ?? ''), $type) !== 0) {
            return false;
        }
        if ($tenant !== '' && $tenant !== 'All Tenants') {
            $itemTenant = (string) ($item['tenant_type'] ?? 'All Tenants');
            if ($itemTenant !== 'All Tenants' && strcasecmp($itemTenant, $tenant) !== 0) {
                return false;
            }
        }
        if ($furnishing !== '' && strcasecmp((string) ($item['furnishing'] ?? ''), $furnishing) !== 0) {
            return false;
        }
        $rent = (int) ($item['rent'] ?? 0);
        if ($minRent > 0 && $rent < $minRent) {
            return false;
        }
        if ($maxRent > 0 && $rent > $maxRent) {
            return false;
        }
        if ($verifiedOnly && empty($item['verified'])) {
            return false;
        }
        if ($amenity !== '' && !in_array($amenity, $item['amenities'] ?? [], true)) {
            return false;
        }
        if ($q !== '') {
            $haystack = strtolower(implode(' ', [
                $item['title'] ?? '',
                $item['locality'] ?? '',
                $item['landmark'] ?? '',
                $item['property_type'] ?? '',
                $item['tenant_type'] ?? '',
                $item['description'] ?? '',
                implode(' ', $item['amenities'] ?? []),
            ]));
            if (!str_contains($haystack, $q)) {
                return false;
            }
        }
        return true;
    });

    $filtered = array_values($filtered);

    usort($filtered, static function (array $a, array $b) use ($sort): int {
        return match ($sort) {
            'rent_asc' => ($a['rent'] ?? 0) <=> ($b['rent'] ?? 0),
            'rent_desc' => ($b['rent'] ?? 0) <=> ($a['rent'] ?? 0),
            'featured' => ((int) !empty($b['featured'])) <=> ((int) !empty($a['featured']))
                ?: strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''),
            default => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''),
        };
    });

    return $filtered;
}

/** Live listing counts + min rent per locality name. */
function get_locality_stats(): array
{
    $stats = [];
    foreach (LOCALITIES as $key => $name) {
        $stats[$name] = ['key' => $key, 'count' => 0, 'min_rent' => null];
    }
    foreach (get_all_listings() as $item) {
        if (($item['availability'] ?? 'Available') !== 'Available') {
            continue;
        }
        $loc = $item['locality'] ?? '';
        if (!isset($stats[$loc])) {
            continue;
        }
        $stats[$loc]['count']++;
        $rent = (int) ($item['rent'] ?? 0);
        if ($stats[$loc]['min_rent'] === null || $rent < $stats[$loc]['min_rent']) {
            $stats[$loc]['min_rent'] = $rent;
        }
    }
    return $stats;
}

/* ---------------- INQUIRIES ---------------- */

function get_all_inquiries(): array
{
    $items = json_read_file('inquiries.json', static fn() => []);
    usort($items, static fn(array $a, array $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return $items;
}

function add_inquiry(array $record): array
{
    $items = json_read_file('inquiries.json', static fn() => []);
    $record['id'] = 'inq_' . date('YmdHis') . '_' . bin2hex(random_bytes(3));
    $record['status'] = $record['status'] ?? 'New';
    $record['created_at'] = date('Y-m-d H:i:s');
    array_unshift($items, $record);
    json_write_file('inquiries.json', $items);
    return $record;
}

function save_all_inquiries(array $items): bool
{
    return json_write_file('inquiries.json', array_values($items));
}

/* ---------------- OWNER SUBMISSIONS ---------------- */

function get_all_submissions(): array
{
    $items = json_read_file('submissions.json', static fn() => []);
    usort($items, static fn(array $a, array $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    return $items;
}

function add_submission(array $record): array
{
    $items = json_read_file('submissions.json', static fn() => []);
    $record['id'] = 'sub_' . date('YmdHis') . '_' . bin2hex(random_bytes(3));
    $record['status'] = 'Pending';
    $record['created_at'] = date('Y-m-d H:i:s');
    array_unshift($items, $record);
    json_write_file('submissions.json', $items);
    return $record;
}

function save_all_submissions(array $items): bool
{
    return json_write_file('submissions.json', array_values($items));
}
