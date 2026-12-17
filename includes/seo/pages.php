<?php
/**
 * SEO landing page registry.
 * Locality pages: includes/seo/localities-a.php, localities-b.php
 * Intent pages (near BHU, single room, students, AC, independent, couples, Hindi): includes/seo/intent-pages.php
 */

function seo_pages(): array
{
    static $pages = null;
    if ($pages !== null) {
        return $pages;
    }
    $pages = [];
    foreach (['localities-c.php', 'localities-a.php', 'localities-b.php', 'flat-pages.php', 'intent-pages.php'] as $file) {
        $path = __DIR__ . '/' . $file;
        if (is_file($path)) {
            $data = require $path;
            if (is_array($data)) {
                foreach ($data as $key => $page) {
                    $page['key'] = $key;
                    $pages[$key] = $page;
                }
            }
        }
    }
    return $pages;
}

function seo_page(string $key): ?array
{
    return seo_pages()[$key] ?? null;
}

function seo_page_by_slug(string $slug): ?array
{
    foreach (seo_pages() as $page) {
        if (($page['slug'] ?? '') === $slug) {
            return $page;
        }
    }
    return null;
}

function seo_locality_pages(): array
{
    $out = [];
    foreach (LOCALITIES as $key => $name) {
        if ($page = seo_page($key)) {
            $out[$key] = $page;
        }
    }
    return $out;
}

/** Locality pages that actually have live listings at that location. */
function active_locality_pages(): array
{
    $stats = get_locality_stats();
    $out = [];
    foreach (seo_locality_pages() as $key => $page) {
        if (($stats[$page['name']]['count'] ?? 0) > 0) {
            $out[$key] = $page;
        }
    }
    return $out;
}

/** Intent pages that have at least one matching live listing. */
function active_intent_pages(): array
{
    return array_filter(seo_intent_pages(), static fn(array $p) => count(listings_for_page($p)) > 0);
}

function seo_intent_pages(): array
{
    return array_filter(seo_pages(), static fn(array $p) => ($p['type'] ?? '') === 'intent');
}

/** Listings that belong on a landing page (by locality or intent filter). */
function listings_for_page(array $page): array
{
    $all = array_filter(get_all_listings(), static fn($l) => ($l['availability'] ?? 'Available') === 'Available');
    $filter = $page['filter'] ?? [];
    $localities = $page['locality_match'] ?? [];
    if (!empty($filter['locality'])) {
        $localities = array_merge($localities, (array) $filter['locality']);
    }

    $matched = array_filter($all, static function (array $l) use ($filter, $localities): bool {
        if ($localities && !in_array($l['locality'] ?? '', $localities, true)) {
            return false;
        }
        if (!empty($filter['property_type']) && !in_array($l['property_type'] ?? '', (array) $filter['property_type'], true)) {
            return false;
        }
        if (!empty($filter['tenant_type']) && !in_array($l['tenant_type'] ?? '', (array) $filter['tenant_type'], true)) {
            return false;
        }
        if (!empty($filter['furnishing']) && !in_array($l['furnishing'] ?? '', (array) $filter['furnishing'], true)) {
            return false;
        }
        if (!empty($filter['amenity']) && !in_array($filter['amenity'], $l['amenities'] ?? [], true)) {
            return false;
        }
        if (!empty($filter['couple_friendly']) && empty($l['couple_friendly'])) {
            return false;
        }
        if (!empty($filter['independent']) && empty($l['independent'])) {
            return false;
        }
        return true;
    });

    $matched = array_values($matched);
    usort($matched, static function (array $a, array $b): int {
        return ((int) !empty($b['featured'])) <=> ((int) !empty($a['featured']))
            ?: strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
    });
    return $matched;
}

/** Rooms from nearby pages, used when a locality has few live listings. */
function nearby_listings(array $page, array $excludeIds, int $limit = 3): array
{
    $out = [];
    foreach ($page['nearby'] ?? [] as $key) {
        $near = seo_page($key);
        if (!$near) {
            continue;
        }
        foreach (listings_for_page($near) as $room) {
            if (in_array($room['id'], $excludeIds, true)) {
                continue;
            }
            $out[$room['id']] = $room;
            $excludeIds[] = $room['id'];
            if (count($out) >= $limit) {
                return array_values($out);
            }
        }
    }
    return array_values($out);
}
