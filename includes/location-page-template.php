<?php
/**
 * Location landing page – homepage-like structure, local SEO content
 */
declare(strict_types=1);
require_once __DIR__ . '/icons.php';

function render_location_page(string $slug): void
{
    $loc = get_location($slug);
    if (!$loc) {
        http_response_code(404);
        require __DIR__ . '/../404.php';
        exit;
    }

    $enquiry = process_enquiry();
    $services = get_services();
    $nearby = get_nearby_locations($slug, 8);
    $pageUrl = location_url($slug);
    $name = $loc['name'];

    $breadcrumbs = [
        ['name' => 'Home', 'url' => url() . '/'],
        ['name' => 'Locations', 'url' => location_url()],
        ['name' => $name, 'url' => ''],
    ];

    $currentPage = 'location-' . $slug;
    $seo = [
        'title' => $loc['meta_title'],
        'description' => $loc['meta_desc'],
        'canonical' => $pageUrl,
        'og_image' => asset('images/hero/hero-main.jpg'),
        'keywords' => $loc['keywords'],
    ];
    $pageSchemas = [
        organization_schema(),
        breadcrumb_schema($breadcrumbs),
        location_service_schema($loc, $pageUrl),
        faq_schema($loc['faqs']),
    ];
    $preloadHero = 'images/hero/hero-main.jpg';

    require __DIR__ . '/header.php';
    render_breadcrumbs($breadcrumbs);
    ?>

    <!-- HERO -->
    <section class="hero loc-hero">
        <div class="hero__media">
            <video
                class="hero__video"
                autoplay
                muted
                loop
                playsinline
                webkit-playsinline
                preload="metadata"
                poster="<?= e(asset('images/hero/hero-main.jpg')) ?>"
                aria-hidden="true"
            >
                <source src="<?= e(asset('videos/hero-location.mp4')) ?>" type="video/mp4">
            </video>
            <img class="hero__fallback" src="<?= e(asset('images/hero/hero-main.jpg')) ?>" alt="Building construction and house construction services in <?= e($name) ?>, Hyderabad" width="1920" height="1080" fetchpriority="high" decoding="async">
        </div>
        <div class="hero__overlay" aria-hidden="true"></div>
        <div class="hero__shape hero__shape--left" aria-hidden="true"></div>
        <div class="hero__shape hero__shape--bottom" aria-hidden="true"></div>

        <div class="hero__inner">
            <div class="container hero__layout">
                <div class="hero__content">
                    <p class="hero__eyebrow">Building Construction · House Construction · <?= e($loc['region']) ?></p>
                    <h1>
                        <span class="hero__title-line">Building Construction in</span>
                        <span class="hero__title-line hero__title-line--accent"><?= e($name) ?></span>
                        <span class="hero__title-line">House &amp; Building Contractors</span>
                    </h1>
                    <p class="hero__lead"><?= e($loc['hero_lead']) ?></p>
                    <div class="hero__actions">
                        <a href="#loc-services" class="btn btn--gold btn--lg btn--pill">Building Construction Services <span aria-hidden="true">→</span></a>
                        <a href="<?= e(whatsapp_link($loc['wa_message'])) ?>" class="btn btn--ghost btn--lg btn--pill" target="_blank" rel="noopener noreferrer">
                            <?= icon('whatsapp', 18) ?>
                            WhatsApp House Construction
                        </a>
                    </div>
                </div>
            </div>

            <div class="hero__meta-bar">
                <div class="container hero__meta">
                    <a class="hero__meta-item" href="tel:<?= e(SITE_PHONE_TEL) ?>">
                        <span class="hero__meta-icon" aria-hidden="true"><?= icon('phone', 18) ?></span>
                        <span>
                            <strong>Call / WhatsApp</strong>
                            <span class="hero__meta-value"><?= e(SITE_PHONE) ?></span>
                        </span>
                    </a>
                    <a class="hero__meta-item" href="<?= e(SITE_ADDRESS_MAP) ?>" target="_blank" rel="noopener noreferrer">
                        <span class="hero__meta-icon" aria-hidden="true"><?= icon('map-pin', 18) ?></span>
                        <span>
                            <strong>Serving <?= e($name) ?></strong>
                            <span class="hero__meta-value">From Badangpet, Hyderabad</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT LOCAL -->
    <section class="about-preview">
        <div class="about-preview__backdrop" aria-hidden="true">
            <img src="<?= e(asset('images/about/about-bg.jpg')) ?>" alt="" width="1920" height="1080" loading="lazy" decoding="async">
            <span class="about-preview__veil"></span>
        </div>
        <div class="container about-preview__grid">
            <div class="about-preview__visual reveal">
                <div class="about-frame">
                    <span class="about-frame__ring" aria-hidden="true"></span>
                    <div class="about-frame__main">
                        <img src="<?= e(asset('images/about/office.jpg')) ?>" alt="Building construction company serving <?= e($name) ?> – Mokshitha Associates" width="800" height="640" loading="lazy" decoding="async">
                    </div>
                    <div class="about-frame__secondary">
                        <img src="<?= e(asset('images/about/team-work.jpg')) ?>" alt="House construction planning team in <?= e($name) ?>" width="420" height="320" loading="lazy" decoding="async">
                    </div>
                    <div class="about-badge">
                        <span class="about-badge__icon"><?= icon('hard-hat', 22) ?></span>
                        <span class="about-badge__text">Building<br>Construction</span>
                    </div>
                </div>
            </div>
            <div class="about-preview__content reveal">
                <p class="about-preview__eyebrow"><span>Building Construction in <?= e($name) ?></span></p>
                <h2>Your local partner for <em>house &amp; building construction</em> in <?= e($name) ?>.</h2>
                <p class="about-preview__lead"><?= e($loc['about']) ?></p>
                <ul class="about-features">
                    <?php foreach ($loc['local_points'] as $pt): ?>
                    <li>
                        <span class="about-features__ico"><?= icon('check', 18) ?></span>
                        <span><strong><?= e($pt['title']) ?>:</strong> <?= e($pt['text']) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?= e(url('contact.php')) ?>" class="btn-learn">
                    Start Building Construction in <?= e($name) ?>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services-showcase" id="loc-services">
        <div class="services-showcase__bg" aria-hidden="true">
            <img src="<?= e(asset('images/services/services-bg.jpg')) ?>" alt="" width="1920" height="1080" loading="lazy" decoding="async">
            <span class="services-showcase__veil"></span>
        </div>
        <div class="container">
            <div class="services-showcase__head reveal">
                <span class="services-badge">Building Construction Services in <?= e($name) ?></span>
                <h2>End-to-end <em>house &amp; building construction</em> support in <?= e($name) ?></h2>
                <p><?= e($loc['services_intro']) ?> Ideal for <?= e($loc['focus']) ?>.</p>
            </div>
            <div class="services-showcase__grid">
                <?php $i = 0; foreach ($services as $svc): if ($i++ >= 6) break;
                    $waMsg = "Hello Mokshitha Associates, I need {$svc['title']} support in {$name}.";
                ?>
                <article class="svc-card reveal">
                    <div class="svc-card__media">
                        <img src="<?= e(asset('images/' . $svc['image'])) ?>" alt="<?= e($svc['title']) ?> in <?= e($name) ?>" width="600" height="375" loading="lazy" decoding="async">
                    </div>
                    <div class="svc-card__icon" aria-hidden="true"><?= icon($svc['icon'], 22) ?></div>
                    <div class="svc-card__body">
                        <h3><?= e($svc['title']) ?> for Building Construction in <?= e($name) ?></h3>
                        <p><?= e($svc['short']) ?></p>
                        <div class="svc-card__actions">
                            <a class="svc-btn svc-btn--navy" href="<?= e(url($svc['slug'] . '.php')) ?>">View Details <span aria-hidden="true">→</span></a>
                            <a class="svc-btn svc-btn--wa" href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener noreferrer">
                                <?= icon('whatsapp', 15) ?> WhatsApp
                            </a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            <div class="section-actions">
                <a href="<?= e(url('services.php')) ?>" class="btn btn--primary btn--pill">View All Services</a>
            </div>
        </div>
    </section>

    <!-- WHY -->
    <section class="section loc-why">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <p class="section-eyebrow">Why Choose Us for Building Construction</p>
                <h2>Trusted building construction company for <?= e($name) ?></h2>
                <p>House construction and building projects delivered with clear drawings, cost planning and human communication your contractor can follow.</p>
            </div>
            <div class="why-grid">
                <?php foreach ($loc['why'] as $item): ?>
                <div class="why-item reveal">
                    <div class="why-item__icon"><?= icon('shield-check', 20) ?></div>
                    <h3><?= e($item['title']) ?></h3>
                    <p><?= e($item['text']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- NEARBY -->
    <?php if ($nearby): ?>
    <section class="section loc-nearby">
        <div class="container">
            <div class="section-header section-header--center reveal">
                <p class="section-eyebrow">Nearby Building Construction Areas</p>
                <h2>House &amp; building construction near <?= e($name) ?></h2>
                <p>Explore building construction pages for neighbouring localities around <?= e($name) ?>.</p>
            </div>
            <div class="loc-chip-grid">
                <?php foreach ($nearby as $n): ?>
                <a class="loc-chip" href="<?= e(location_url($n['slug'])) ?>"><?= e($n['name']) ?></a>
                <?php endforeach; ?>
                <a class="loc-chip loc-chip--all" href="<?= e(location_url()) ?>">All 50 Locations →</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- FAQ -->
    <section class="section">
        <div class="container" style="max-width:860px">
            <div class="section-header section-header--center reveal">
                <p class="section-eyebrow">Building Construction FAQs</p>
                <h2>Common questions on house &amp; building construction in <?= e($name) ?></h2>
            </div>
            <div class="faq-list">
                <?php foreach ($loc['faqs'] as $faq): ?>
                <details class="faq-item reveal">
                    <summary><?= e($faq['q']) ?></summary>
                    <div class="faq-item__body"><p><?= e($faq['a']) ?></p></div>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-banner">
        <div class="container text-center">
            <h2>Ready to start building construction in <?= e($name) ?>?</h2>
            <p>Share your plot details and get guidance on house construction, building design, estimation and construction support.</p>
            <div class="hero__actions" style="justify-content:center;margin-top:1.5rem">
                <a href="<?= e(url('contact.php')) ?>" class="btn btn--gold btn--lg btn--pill">Get Building Construction Quote</a>
                <a href="<?= e(whatsapp_link($loc['wa_message'])) ?>" class="btn btn--wa btn--lg btn--pill" target="_blank" rel="noopener noreferrer"><?= icon('whatsapp', 18) ?> WhatsApp Now</a>
            </div>
        </div>
    </section>

    <!-- ENQUIRY -->
    <section class="section" id="enquiry">
        <div class="container contact-grid">
            <div>
                <p class="section-eyebrow">Building Construction Enquiry – <?= e($name) ?></p>
                <h2>Tell us about your building project</h2>
                <p>Mention house construction or building construction in <?= e($name) ?> so we can guide the right next steps.</p>
                <div class="contact-row">
                    <div class="contact-row__icon"><?= icon('map-pin', 18) ?></div>
                    <div>
                        <strong>Location</strong>
                        <span><?= e($name) ?>, <?= e($loc['region']) ?></span>
                    </div>
                </div>
                <div class="contact-row">
                    <div class="contact-row__icon"><?= icon('phone', 18) ?></div>
                    <div>
                        <strong>Phone</strong>
                        <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE) ?></a>
                    </div>
                </div>
                <div class="contact-row">
                    <div class="contact-row__icon"><?= icon('mail', 18) ?></div>
                    <div>
                        <strong>Email</strong>
                        <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
                    </div>
                </div>
            </div>
            <?php render_enquiry_form([
                'enquiry' => $enquiry,
                'selected_service' => 'Project in ' . $name,
                'id' => 'location-enquiry-form',
            ]); ?>
        </div>
    </section>

    <?php
    require __DIR__ . '/footer.php';
}

function location_service_schema(array $loc, string $pageUrl): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'Building Construction in ' . $loc['name'] . ' – ' . SITE_NAME,
        'alternateName' => 'House Construction in ' . $loc['name'],
        'description' => $loc['meta_desc'],
        'url' => $pageUrl,
        'telephone' => SITE_PHONE,
        'email' => SITE_EMAIL,
        'image' => asset('images/logo.png'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Plot No. 89, Nivasainica Associates, Almasinda, Badangpet',
            'addressLocality' => 'Hyderabad',
            'addressRegion' => 'Telangana',
            'postalCode' => '500058',
            'addressCountry' => 'IN',
        ],
        'areaServed' => [
            '@type' => 'Place',
            'name' => $loc['name'] . ', ' . $loc['region'],
        ],
        'knowsAbout' => [
            'Building construction',
            'House construction',
            'Residential building construction',
            'Architectural design',
            'Structural engineering',
        ],
        'priceRange' => '$$',
    ];
}
