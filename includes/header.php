<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/breadcrumbs.php';
require_once __DIR__ . '/enquiry-handler.php';

$currentPage = $currentPage ?? '';
$seo = $seo ?? [];
$pageSchemas = $pageSchemas ?? [];
$preloadHero = $preloadHero ?? null;
$bodyClass = $bodyClass ?? '';
$servicesNav = get_services();
$isHome = $currentPage === 'home';
$isServices = str_starts_with((string) $currentPage, 'service') || $currentPage === 'services';
$isLocations = $currentPage === 'locations' || str_starts_with((string) $currentPage, 'location-');
$locationsNav = get_locations_by_priority();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0B1F3A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="mobile-web-app-capable" content="yes">
    <?php render_seo($seo); ?>
    <link rel="icon" type="image/png" href="<?= e(asset('icons/favicon.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('icons/apple-touch-icon.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>?v=hero45">
    <?php if ($preloadHero): ?>
    <link rel="preload" as="image" href="<?= e(asset($preloadHero)) ?>" fetchpriority="high">
    <?php endif; ?>
    <?php
    if (!empty($pageSchemas)) {
        render_json_ld(...$pageSchemas);
    }
    ?>
</head>
<body class="app-shell <?= e($bodyClass) ?>">
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="top-marquee" aria-label="Announcements">
        <div class="top-marquee__track">
            <?php
            $marqueeItems = [
                'Building Construction · House Construction · Architecture',
                'Free Building Consultation Available',
                'Call / WhatsApp ' . SITE_PHONE,
                'Residential · Commercial · Villa Construction',
                SITE_TAGLINE,
                'Building Contractors · Badangpet · Hyderabad',
            ];
            for ($loop = 0; $loop < 2; $loop++):
            ?>
            <div class="top-marquee__group" <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>>
                <?php foreach ($marqueeItems as $item): ?>
                <span class="top-marquee__item"><?= e($item) ?></span>
                <span class="top-marquee__dot" aria-hidden="true">◆</span>
                <?php endforeach; ?>
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <header class="site-header" id="site-header">
        <div class="hdr-main">
            <div class="container hdr-main__row">
                <a href="<?= e(url()) ?>/" class="hdr-logo" aria-label="<?= e(SITE_NAME) ?> Home">
                    <img src="<?= e(asset('images/logo.png')) ?>" alt="<?= e(SITE_NAME) ?>" width="200" height="66" decoding="async">
                </a>

                <nav class="hdr-menu" id="main-nav" aria-label="Primary">
                    <div class="mnav-brand">
                        <a href="<?= e(url()) ?>/" class="mnav-brand__logo">
                            <img src="<?= e(asset('images/logo.png')) ?>" alt="<?= e(SITE_NAME) ?>" width="180" height="60" decoding="async">
                        </a>
                        <p class="mnav-brand__tag"><?= e(SITE_TAGLINE) ?></p>
                        <span class="mnav-brand__line" aria-hidden="true"></span>
                    </div>

                    <ul class="hdr-menu__list">
                        <li><a class="hdr-link <?= $isHome ? 'is-active' : '' ?>" href="<?= e(url()) ?>/"><span class="hdr-link__dot" aria-hidden="true"></span>Home</a></li>
                        <li><a class="hdr-link <?= $currentPage === 'about' ? 'is-active' : '' ?>" href="<?= e(url('about.php')) ?>"><span class="hdr-link__dot" aria-hidden="true"></span>About</a></li>
                        <li class="has-dropdown">
                            <a class="hdr-link <?= $isServices ? 'is-active' : '' ?>" href="<?= e(url('services.php')) ?>" aria-haspopup="true">
                                <span class="hdr-link__dot" aria-hidden="true"></span>
                                Services
                                <svg class="chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                            </a>
                            <div class="dropdown" role="menu">
                                <div class="dropdown__grid">
                                    <?php foreach ($servicesNav as $svc): ?>
                                    <a href="<?= e(url($svc['slug'] . '.php')) ?>" role="menuitem"><?= e($svc['title']) ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </li>
                        <li><a class="hdr-link <?= $currentPage === 'projects' ? 'is-active' : '' ?>" href="<?= e(url('projects.php')) ?>"><span class="hdr-link__dot" aria-hidden="true"></span>Projects</a></li>
                        <li class="has-dropdown has-dropdown--locations">
                            <a class="hdr-link <?= $isLocations ? 'is-active' : '' ?>" href="<?= e(location_url()) ?>" aria-haspopup="true">
                                <span class="hdr-link__dot" aria-hidden="true"></span>
                                Locations
                                <svg class="chevron" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                            </a>
                            <div class="dropdown dropdown--locations" role="menu">
                                <div class="dropdown__locations">
                                    <?php foreach ($locationsNav as $priority => $list): if (!$list) continue; ?>
                                    <div class="dropdown__loc-col">
                                        <p class="dropdown__loc-title"><?= e(priority_label((int) $priority)) ?></p>
                                        <?php foreach ($list as $loc): ?>
                                        <a href="<?= e(location_url($loc['slug'])) ?>" role="menuitem"><?= e($loc['name']) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="dropdown__loc-foot">
                                    <a href="<?= e(location_url()) ?>">View all <?= count(get_locations()) ?> locations →</a>
                                </div>
                            </div>
                        </li>
                        <li><a class="hdr-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>" href="<?= e(url('contact.php')) ?>"><span class="hdr-link__dot" aria-hidden="true"></span>Contact</a></li>
                    </ul>

                    <div class="mnav-foot">
                        <a class="mnav-call" href="tel:<?= e(SITE_PHONE_TEL) ?>">
                            <span class="mnav-call__label">Call / WhatsApp</span>
                            <strong><?= e(SITE_PHONE) ?></strong>
                        </a>
                        <a class="mnav-wa" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a>
                    </div>
                </nav>

                <div class="hdr-actions">
                    <a class="hdr-cta" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Free Consultation
                        <span aria-hidden="true">→</span>
                    </a>
                    <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="Open menu">
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <main id="main">
