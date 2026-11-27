<?php
/**
 * Dynamic XML sitemap – served as /sitemap.xml via .htaccess
 */
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

header('Content-Type: application/xml; charset=UTF-8');

$pages = [
    ['loc' => url() . '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => url('about.php'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => url('services.php'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => url('projects.php'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => url('contact.php'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => url('privacy-policy.php'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => url('terms-and-conditions.php'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => url('sitemap.php'), 'priority' => '0.4', 'changefreq' => 'monthly'],
    ['loc' => location_url(), 'priority' => '0.85', 'changefreq' => 'weekly'],
];

foreach (get_services() as $svc) {
    $pages[] = [
        'loc' => url($svc['slug'] . '.php'),
        'priority' => '0.8',
        'changefreq' => 'monthly',
    ];
}

foreach (get_locations() as $loc) {
    $priority = match ((int) $loc['priority']) {
        1 => '0.85',
        2 => '0.8',
        3 => '0.75',
        default => '0.7',
    };
    $pages[] = [
        'loc' => location_url($loc['slug']),
        'priority' => $priority,
        'changefreq' => 'weekly',
    ];
}

$lastmod = date('Y-m-d');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($pages as $p): ?>
  <url>
    <loc><?= htmlspecialchars($p['loc'], ENT_XML1) ?></loc>
    <lastmod><?= $lastmod ?></lastmod>
    <changefreq><?= $p['changefreq'] ?></changefreq>
    <priority><?= $p['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
