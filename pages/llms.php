<?php
header('Content-Type: text/plain; charset=UTF-8');

$available = filter_listings([]);
$totalCount = count($available);
$minRent = $totalCount ? min(array_map(static fn($r) => (int) $r['rent'], $available)) : 7000;
$stats = get_locality_stats();

echo "# " . SITE_NAME . "\n\n";
echo "> " . SITE_TAGLINE . " — " . $totalCount . "+ verified 1 BHK, 2 BHK, 3 BHK, 4 BHK flats, apartments, independent houses, and single rooms across Varanasi (Banaras), Uttar Pradesh starting from " . format_inr($minRent) . "/month.\n\n";
echo "- Contact / WhatsApp: " . CONTACT_PHONE_DISPLAY . "\n";
echo "- Email: " . CONTACT_EMAIL . "\n";
echo "- Desk Location: " . OFFICE_ADDRESS . "\n";
echo "- Hours: " . OFFICE_HOURS . "\n\n";

echo "## Core Pages\n\n";
echo "- [Home](" . absolute_url('/') . "): Search flats and rooms by Varanasi locality, property type, tenant preference, and monthly budget.\n";
echo "- [Browse All Properties](" . absolute_url('/rooms/') . "): Filterable catalog of all " . $totalCount . "+ available flats, duplexes, houses, and rooms.\n";
echo "- [Varanasi Area & Rent Guide](" . absolute_url('/varanasi-areas/') . "): Locality-by-locality comparison of rents, connectivity, and family suitability.\n";
echo "- [Varanasi Rental Blog](" . absolute_url('/blog/') . "): In-depth guides on Varanasi rent ranges, colony comparisons, rent agreements, and moving checklists.\n";
echo "- [List Your Room Free](" . absolute_url('/post-property/') . "): Free property submission portal for Varanasi landlords and caretakers.\n\n";

echo "## Active Varanasi Localities\n\n";
foreach (active_locality_pages() as $key => $lp) {
    $st = $stats[$lp['name']] ?? ['count' => 0, 'min_rent' => null];
    $rangeText = $st['min_rent'] ? ('from ' . format_inr($st['min_rent']) . '/month') : ($lp['avg_rent'] ?? '');
    echo "- [" . $lp['h1'] . "](" . absolute_url(landing_url($key)) . "): " . (int) $st['count'] . " verified listings (" . $rangeText . ").\n";
}
echo "\n";

echo "## Flat & Room Type Pages\n\n";
foreach (active_intent_pages() as $key => $ip) {
    echo "- [" . $ip['h1'] . "](" . absolute_url(landing_url($key)) . "): " . ($ip['card_summary'] ?? '') . "\n";
}
echo "\n";

echo "## Varanasi Rental Guides (Blog)\n\n";
foreach (blog_posts() as $post) {
    echo "- [" . ($post['title'] ?? 'Guide') . "](" . absolute_url(blog_url($post)) . "): " . ($post['excerpt'] ?? '') . "\n";
}
echo "\n";

echo "## Information & Policies\n\n";
echo "- [About Us](" . absolute_url('/about-us/') . "): Local operations, photo verification approach, and coverage across Banaras.\n";
echo "- [Contact Us](" . absolute_url('/contact/') . "): Schedule visits or share custom room requirements on WhatsApp.\n";
echo "- [Privacy Policy](" . absolute_url('/privacy-policy/') . "): Handling of inquiry contact details, uploaded property images, and cookies.\n";
echo "- [Disclaimer](" . absolute_url('/disclaimer/') . "): Rental estimates, availability updates, and physical inspection guidance.\n";
echo "- [Terms & Conditions](" . absolute_url('/terms-and-conditions/') . "): Platform usage guidelines for tenants and landlords.\n";
echo "- [XML Sitemap](" . absolute_url('/sitemap.xml') . "): Full machine-readable URL and image index.\n";
echo "- [Robots.txt](" . absolute_url('/robots.txt') . "): Search crawler instructions.\n";
