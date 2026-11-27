<?php
/**
 * All service locations index
 */
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/enquiry-handler.php';

$enquiry = process_enquiry();
$currentPage = 'locations';
$grouped = get_locations_by_priority();
$total = count(get_locations());

$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Locations', 'url' => ''],
];

$seo = [
    'title' => 'Building Construction in Hyderabad Locations | House Construction Company | Mokshitha Associates',
    'description' => 'Building construction and house construction services across 50 Hyderabad & Ranga Reddy locations including Badangpet, Almasguda, Meerpet, LB Nagar, Shamshabad and Secunderabad. Mokshitha Associates – building contractors & design consultants.',
    'canonical' => location_url(),
    'og_image' => asset('images/hero/hero-main.jpg'),
    'keywords' => 'building construction Hyderabad, house construction Badangpet, building contractors Meerpet, home construction Almasguda, residential building construction LB Nagar, villa construction Shamshabad, building construction company Hyderabad, Mokshitha Associates',
];
$pageSchemas = [
    organization_schema(),
    breadcrumb_schema($breadcrumbs),
];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background-image:url('<?= e(asset('images/hero/hero-about.jpg')) ?>')">
    <div class="container">
        <p class="section-eyebrow" style="color:var(--gold-soft)">Building Construction Areas</p>
        <h1>Building Construction &amp; House Construction Across <?= (int) $total ?> Hyderabad Locations</h1>
        <p>From Badangpet and Almasguda to LB Nagar, Shamshabad and Secunderabad — local building contractors support with architectural planning, structural design, estimation and house construction guidance.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header section-header--center">
            <span class="section-eyebrow">Building Construction Coverage</span>
            <h2>Choose your locality for house &amp; building construction</h2>
            <p>Each page targets building construction in that area — with services, FAQs and clear next steps for your plot.</p>
        </div>

        <?php foreach ($grouped as $priority => $list): if (!$list) continue; ?>
        <div class="loc-group reveal">
            <div class="loc-group__head">
                <span class="loc-group__num">P<?= (int) $priority ?></span>
                <div>
                    <h2><?= e(priority_label((int) $priority)) ?></h2>
                    <p><?= count($list) ?> localities</p>
                </div>
            </div>
            <div class="loc-grid">
                <?php foreach ($list as $loc): ?>
                <a class="loc-card" href="<?= e(location_url($loc['slug'])) ?>">
                    <span class="loc-card__ico"><?= icon('map-pin', 18) ?></span>
                    <span class="loc-card__body">
                        <strong><?= e($loc['name']) ?></strong>
                        <span><?= e($loc['region']) ?></span>
                    </span>
                    <span class="loc-card__arrow" aria-hidden="true">→</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="cta-banner">
    <div class="container text-center">
        <h2>Don’t see your exact locality?</h2>
        <p>We still support nearby Hyderabad and Ranga Reddy projects. Tell us your plot location and we will guide the next steps.</p>
        <div style="margin-top:1.5rem;display:flex;gap:0.75rem;justify-content:center;flex-wrap:wrap">
            <a href="<?= e(url('contact.php')) ?>" class="btn btn--gold btn--lg btn--pill">Contact Us</a>
            <a href="<?= e(whatsapp_link('Hello Mokshitha Associates, I want services near my location in Hyderabad.')) ?>" class="btn btn--wa btn--lg btn--pill" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp', 18) ?> WhatsApp</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
