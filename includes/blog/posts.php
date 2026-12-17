<?php
/**
 * Blog post loader, inline link renderer, TOC builder, word counter, and BlogPosting JSON-LD.
 */

function blog_posts(): array
{
    static $posts = null;
    if ($posts !== null) {
        return $posts;
    }
    $posts = [];
    for ($i = 1; $i <= 4; $i++) {
        $file = __DIR__ . '/articles/batch-' . $i . '.php';
        if (is_file($file)) {
            $data = require $file;
            if (is_array($data)) {
                foreach ($data as $post) {
                    if (!empty($post['slug'])) {
                        $posts[$post['slug']] = $post;
                    }
                }
            }
        }
    }
    uasort($posts, static fn(array $a, array $b): int => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
    return $posts;
}

function blog_post_by_slug(string $slug): ?array
{
    return blog_posts()[$slug] ?? null;
}

function blog_url(array $post): string
{
    return url('/blog/' . rawurlencode((string) ($post['slug'] ?? '')) . '/');
}

function blog_categories(): array
{
    $cats = [];
    foreach (blog_posts() as $post) {
        $c = (string) ($post['category'] ?? 'Guides');
        $cats[$c] = ($cats[$c] ?? 0) + 1;
    }
    return $cats;
}

/**
 * Safely renders inline internal links encoded as [[/path/|anchor text]].
 * All surrounding text and link labels are HTML-escaped.
 */
function render_blog_inline(string $text): string
{
    $pattern = '/\[\[([^|\]]+)\|([^\]]+)\]\]/';
    $out = '';
    $offset = 0;

    if (preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE)) {
        foreach ($matches[0] as $idx => $fullMatch) {
            $pos = $fullMatch[1];
            if ($pos > $offset) {
                $out .= e(substr($text, $offset, $pos - $offset));
            }
            $rawHref = trim($matches[1][$idx][0]);
            $label = trim($matches[2][$idx][0]);
            $href = str_starts_with($rawHref, '/') ? url($rawHref) : url('/' . ltrim($rawHref, '/'));
            $out .= '<a href="' . e($href) . '">' . e($label) . '</a>';
            $offset = $pos + strlen($fullMatch[0]);
        }
    }
    if ($offset < strlen($text)) {
        $out .= e(substr($text, $offset));
    }
    return $out;
}

function blog_plain_text(array $post): string
{
    $parts = [$post['title'] ?? '', $post['excerpt'] ?? ''];
    foreach ($post['blocks'] ?? [] as $b) {
        $type = $b['type'] ?? '';
        if ($type === 'h2' || $type === 'p') {
            $parts[] = $b['text'] ?? '';
        } elseif ($type === 'ul') {
            foreach ($b['items'] ?? [] as $item) {
                $parts[] = $item;
            }
        } elseif ($type === 'callout') {
            $parts[] = $b['title'] ?? '';
            $parts[] = $b['text'] ?? '';
        }
    }
    $joined = implode(' ', $parts);
    // Strip [[/url/|label]] down to just label for accurate visible word count
    $joined = preg_replace('/\[\[[^|\]]+\|([^\]]+)\]\]/', '$1', $joined) ?? $joined;
    $joined = str_replace('₹', 'Rs ', $joined);
    return trim(preg_replace('/\s+/', ' ', $joined) ?? '');
}

function blog_word_count(array $post): int
{
    $plain = blog_plain_text($post);
    $words = preg_split('/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY);
    return is_array($words) ? count($words) : 0;
}

function blog_reading_minutes(array $post): int
{
    return max(1, (int) ceil(blog_word_count($post) / 220));
}

function blog_toc(array $post): array
{
    $toc = [];
    foreach ($post['blocks'] ?? [] as $b) {
        if (($b['type'] ?? '') === 'h2' && !empty($b['text'])) {
            $id = $b['id'] ?? sanitize_slug($b['text']);
            $toc[] = ['id' => $id, 'text' => $b['text']];
        }
    }
    return $toc;
}

function blog_images(array $post): array
{
    $imgs = [];
    if (!empty($post['cover_image'])) {
        $imgs[] = $post['cover_image'];
    }
    foreach ($post['blocks'] ?? [] as $b) {
        if (($b['type'] ?? '') === 'img' && !empty($b['src'])) {
            $imgs[] = $b['src'];
        }
    }
    return array_values(array_unique($imgs));
}

function blog_related_posts(array $current, int $limit = 4): array
{
    $others = array_values(array_filter(
        blog_posts(),
        static fn(array $p): bool => ($p['slug'] ?? '') !== ($current['slug'] ?? '')
    ));

    $explicit = (array) ($current['related_slugs'] ?? []);
    $curCat = (string) ($current['category'] ?? '');
    $curLoc = (string) ($current['locality'] ?? '');

    usort($others, static function (array $a, array $b) use ($explicit, $curCat, $curLoc): int {
        $aScore = (in_array($a['slug'], $explicit, true) ? 10 : 0)
            + (($curLoc !== '' && ($a['locality'] ?? '') === $curLoc) ? 3 : 0)
            + (($a['category'] ?? '') === $curCat ? 2 : 0);
        $bScore = (in_array($b['slug'], $explicit, true) ? 10 : 0)
            + (($curLoc !== '' && ($b['locality'] ?? '') === $curLoc) ? 3 : 0)
            + (($b['category'] ?? '') === $curCat ? 2 : 0);
        return $bScore <=> $aScore ?: strcmp($b['published_at'] ?? '', $a['published_at'] ?? '');
    });

    return array_slice($others, 0, $limit);
}

function blog_posts_for_locality(string $localityName, int $limit = 4): array
{
    $matched = array_values(array_filter(
        blog_posts(),
        static fn(array $p): bool => strcasecmp((string) ($p['locality'] ?? ''), $localityName) === 0
    ));
    return array_slice($matched, 0, $limit);
}

function blog_posting_schema(array $post): array
{
    $imgs = array_map(static fn(string $p): string => absolute_url(asset_url($p)), blog_images($post));
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $post['title'] ?? '',
        'description' => $post['meta_description'] ?? ($post['excerpt'] ?? ''),
        'image' => $imgs,
        'datePublished' => ($post['published_at'] ?? '2026-12-17') . 'T09:00:00+05:30',
        'dateModified' => ($post['updated_at'] ?? $post['published_at'] ?? '2026-12-17') . 'T09:00:00+05:30',
        'wordCount' => blog_word_count($post),
        'inLanguage' => ($post['lang'] ?? 'en-IN'),
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => absolute_url(blog_url($post)),
        ],
        'author' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'url' => absolute_url('/'),
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => absolute_url('assets/images/logo.svg'),
            ],
        ],
    ];
}
