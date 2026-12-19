<?php
header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Allow: /llms.txt\n";
echo "Disallow: /admin/\n";
echo "Disallow: /data/\n";
echo "Disallow: /includes/\n";
echo "Disallow: /pages/\n";
echo "Disallow: /rooms/?*\n";
echo "Disallow: /*?*sort=\n";
echo "\n";
echo 'Sitemap: ' . absolute_url('/sitemap.xml') . "\n";
