<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$currentPage = 'sitemap';
$services = get_services();
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Sitemap', 'url' => ''],
];
$seo = [
    'title' => 'Sitemap | Mokshitha Associates',
    'description' => 'HTML sitemap of all Mokshitha Associates website pages including services, projects and contact.',
    'canonical' => url('sitemap.php'),
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background:var(--navy)">
    <div class="container">
        <h1>Sitemap</h1>
        <p>Browse all public pages on the Mokshitha Associates website.</p>
    </div>
</section>

<section class="section">
    <div class="container sitemap-cols">
        <div>
            <h2>Main Pages</h2>
            <a href="<?= e(url()) ?>/">Home</a>
            <a href="<?= e(url('about.php')) ?>">About Us</a>
            <a href="<?= e(url('services.php')) ?>">All Services</a>
            <a href="<?= e(url('projects.php')) ?>">Projects</a>
            <a href="<?= e(location_url()) ?>">Locations</a>
            <a href="<?= e(url('contact.php')) ?>">Contact</a>
            <a href="<?= e(url('privacy-policy.php')) ?>">Privacy Policy</a>
            <a href="<?= e(url('terms-and-conditions.php')) ?>">Terms &amp; Conditions</a>
        </div>
        <div>
            <h2>Services</h2>
            <?php $half = (int) ceil(count($services) / 2); $i = 0; foreach ($services as $svc): if ($i++ >= $half) break; ?>
            <a href="<?= e(url($svc['slug'] . '.php')) ?>"><?= e($svc['title']) ?></a>
            <?php endforeach; ?>
        </div>
        <div>
            <h2>More Services</h2>
            <?php $i = 0; foreach ($services as $svc): if ($i++ < $half) continue; ?>
            <a href="<?= e(url($svc['slug'] . '.php')) ?>"><?= e($svc['title']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container" style="margin-top:3rem">
        <h2 style="margin-bottom:1rem">Service Locations</h2>
        <div class="loc-chip-grid">
            <?php foreach (get_locations() as $loc): ?>
            <a class="loc-chip" href="<?= e(location_url($loc['slug'])) ?>"><?= e($loc['name']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
