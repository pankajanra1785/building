<?php
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['HTTPS'] = 'off';
$_SERVER['REQUEST_METHOD'] = 'GET';

$pages = [
    'index.php', 'about.php', 'services.php', 'contact.php', 'projects.php',
    'buildings.php', 'structural-engineering.php', 'architectural-designs.php',
    'planning-permissions.php', 'estimation-boq.php', 'construction.php',
    'land-survey.php', 'layout-designing.php', 'property-valuation.php',
    'rcc-steel-design.php', 'rcc-structure.php', 'steel-structures.php',
    'industrial-structures.php', 'precast-pt-prestress.php', 'sub-structures.php',
    'bridge-design.php', 'seismic-wind-analysis.php', 'etabs-staad.php',
    'building-testing-strengthening.php', 'project-types.php',
    'privacy-policy.php', 'terms-and-conditions.php', 'sitemap.php', '404.php',
    'locations.php', 'location.php?slug=badangpet',
];

foreach ($pages as $p) {
    $_SERVER['SCRIPT_NAME'] = '/bulding/' . $p;
    $_SERVER['REQUEST_URI'] = '/bulding/' . $p;
    ob_start();
    try {
        include __DIR__ . '/../' . $p;
        $html = ob_get_clean();
        $ok = str_contains($html, 'Mokshitha') || str_contains($html, 'urlset');
        echo ($ok ? 'OK' : 'FAIL') . " {$p} (" . strlen($html) . " bytes)\n";
        if (!$ok) {
            echo substr(strip_tags($html), 0, 200) . "\n";
        }
    } catch (Throwable $e) {
        ob_end_clean();
        echo "ERR {$p}: " . $e->getMessage() . "\n";
    }
}
