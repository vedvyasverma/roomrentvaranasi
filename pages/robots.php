<?php
header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /rooms/?*\n";
echo "Disallow: /*?*sort=\n";
echo "\n";
echo 'Sitemap: ' . absolute_url('/sitemap.xml') . "\n";
