<?php
header('Content-Type: application/xml; charset=UTF-8');

$latest = '2026-12-17';
foreach (get_all_listings() as $l) {
    $d = substr((string) ($l['updated_at'] ?? $l['created_at'] ?? ''), 0, 10);
    if ($d > $latest) {
        $latest = $d;
    }
}

$urls = [
    ['/', $latest, 'daily', '1.0'],
    ['/rooms/', $latest, 'daily', '0.9'],
    ['/varanasi-areas/', $latest, 'weekly', '0.8'],
    ['/blog/', $latest, 'daily', '0.85'],
];
foreach (active_locality_pages() as $page) {
    $urls[] = ['/' . $page['slug'] . '/', $latest, 'daily', '0.9'];
}
foreach (active_intent_pages() as $page) {
    $urls[] = ['/' . $page['slug'] . '/', $latest, 'daily', '0.8'];
}
foreach (blog_posts() as $post) {
    $d = substr((string) ($post['updated_at'] ?? $post['published_at'] ?? $latest), 0, 10) ?: $latest;
    $urls[] = ['/blog/' . $post['slug'] . '/', $d, 'monthly', '0.75', ['images' => blog_images($post)]];
}
foreach (get_all_listings() as $l) {
    if (($l['availability'] ?? 'Available') !== 'Available') {
        continue;
    }
    $d = substr((string) ($l['updated_at'] ?? $l['created_at'] ?? $latest), 0, 10) ?: $latest;
    $urls[] = ['/room/' . $l['slug'] . '/', $d, 'weekly', '0.7', $l];
}
$urls[] = ['/post-property/', $latest, 'monthly', '0.5'];
$urls[] = ['/about-us/', $latest, 'monthly', '0.4'];
$urls[] = ['/contact/', $latest, 'monthly', '0.4'];
$urls[] = ['/privacy-policy/', $latest, 'monthly', '0.3'];
$urls[] = ['/disclaimer/', $latest, 'monthly', '0.3'];
$urls[] = ['/terms-and-conditions/', $latest, 'monthly', '0.3'];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= e(absolute_url($u[0])) ?></loc>
    <lastmod><?= e($u[1]) ?></lastmod>
    <changefreq><?= e($u[2]) ?></changefreq>
    <priority><?= e($u[3]) ?></priority>
<?php if (!empty($u[4])): foreach (array_slice($u[4]['images'] ?? [], 0, 3) as $img): ?>
    <image:image><image:loc><?= e(absolute_url(asset_url($img))) ?></image:loc></image:image>
<?php endforeach; endif; ?>
  </url>
<?php endforeach; ?>
</urlset>
