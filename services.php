<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/icons.php';

$currentPage = 'services';
$services = get_services();
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Services', 'url' => ''],
];
$seo = [
    'title' => 'Our Services | Structural Engineering, Architecture & Construction',
    'description' => 'Explore Mokshitha Associates services including RCC structure, steel structures, industrial structures, precast/PT/prestress, sub structures, bridge design, architectural design and more.',
    'canonical' => url('services.php'),
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background-image:url('<?= e(asset('images/services/structural.jpg')) ?>')">
    <div class="container">
        <p class="section-eyebrow" style="color:var(--gold-soft)">Services</p>
        <h1>Professional engineering and construction services</h1>
        <p>A complete consultancy suite for buildings—from design and analysis to permissions, estimation and execution support.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">What We Offer</span>
            <h2>All services at a glance</h2>
            <p>Select a service to read detailed scope, benefits, methodology and FAQs.</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $svc): ?>
            <article class="service-card">
                <div class="service-card__media">
                    <img src="<?= e(asset('images/' . $svc['image'])) ?>" alt="<?= e($svc['title']) ?> services by Mokshitha Associates" width="600" height="375" loading="lazy" decoding="async">
                    <div class="service-card__icon"><?= icon($svc['icon'], 20) ?></div>
                </div>
                <div class="service-card__body">
                    <h3><?= e($svc['title']) ?></h3>
                    <p><?= e($svc['short']) ?></p>
                    <a class="service-card__link" href="<?= e(url($svc['slug'] . '.php')) ?>">Learn More <?= icon('arrow', 16) ?></a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="cta-banner" style="background-image:url('<?= e(asset('images/cta-bg.jpg')) ?>')">
            <h2>Need help choosing the right service?</h2>
            <p>Share your project type and we will recommend the most relevant engineering and design support.</p>
            <div class="cta-banner__actions">
                <a href="<?= e(url('contact.php')) ?>" class="btn btn--gold">Talk to Us</a>
                <a href="<?= e(whatsapp_link()) ?>" class="btn btn--outline-light" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
