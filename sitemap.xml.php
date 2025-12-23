<?php
/**
 * Grafionyx Studio - XML Sitemap
 * Dynamic sitemap generation for SEO
 */

header('Content-Type: application/xml; charset=utf-8');
header('Content-Disposition: inline; filename="sitemap.xml"');

$baseUrl = 'https://www.grafionyx.com'; // Change to your domain
$pages = [
    [
        'loc' => $baseUrl . '/',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'weekly',
        'priority' => '1.0'
    ],
    [
        'loc' => $baseUrl . '/#about',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'monthly',
        'priority' => '0.9'
    ],
    [
        'loc' => $baseUrl . '/#services',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'monthly',
        'priority' => '0.9'
    ],
    [
        'loc' => $baseUrl . '/#why-choose',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'monthly',
        'priority' => '0.8'
    ],
    [
        'loc' => $baseUrl . '/#contact',
        'lastmod' => date('Y-m-d'),
        'changefreq' => 'monthly',
        'priority' => '0.9'
    ]
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($pages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($page['loc'], ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>" . $page['lastmod'] . "</lastmod>\n";
    echo "    <changefreq>" . $page['changefreq'] . "</changefreq>\n";
    echo "    <priority>" . $page['priority'] . "</priority>\n";
    echo "  </url>\n";
}

echo "</urlset>";
?>
