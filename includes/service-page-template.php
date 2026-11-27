<?php
/**
 * Renders a full service detail page from slug
 */
declare(strict_types=1);
require_once __DIR__ . '/icons.php';
require_once __DIR__ . '/service-content.php';

function render_service_page(string $slug): void
{
    $service = get_service($slug);
    $content = get_service_content($slug);
    if (!$service || !$content) {
        http_response_code(404);
        require __DIR__ . '/../404.php';
        exit;
    }

    $enquiry = process_enquiry();
    $pageUrl = url($slug . '.php');
    $breadcrumbs = [
        ['name' => 'Home', 'url' => url() . '/'],
        ['name' => 'Services', 'url' => url('services.php')],
        ['name' => $service['title'], 'url' => ''],
    ];

    $currentPage = 'service-' . $slug;
    $seo = [
        'title' => $service['meta_title'],
        'description' => $service['meta_desc'],
        'canonical' => $pageUrl,
        'og_image' => asset('images/' . $service['image']),
        'keywords' => $service['title'] . ', Mokshitha Associates, Structural Engineering Services',
    ];
    $pageSchemas = [
        organization_schema(),
        breadcrumb_schema($breadcrumbs),
        service_schema($service, $pageUrl),
        faq_schema($content['faqs']),
    ];
    $preloadHero = 'images/' . $service['image'];

    require __DIR__ . '/header.php';
    render_breadcrumbs($breadcrumbs);
    ?>

    <section class="page-hero" style="background-image:url('<?= e(asset('images/' . $service['image'])) ?>')">
        <div class="container">
            <p class="section-eyebrow" style="color:var(--gold-soft)">Our Services</p>
            <h1><?= e($content['hero']) ?></h1>
            <p><?= e($content['lead']) ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container two-col-content">
            <div class="content-block">
                <img class="service-detail-img reveal" src="<?= e(asset('images/' . $service['image'])) ?>" alt="<?= e($service['title']) ?> – Mokshitha Associates" width="900" height="560" style="width:100%;border-radius:var(--radius-lg);margin-bottom:2rem;aspect-ratio:16/10;object-fit:cover" loading="eager" decoding="async">

                <h2>Service Overview</h2>
                <p><?= e($content['overview']) ?></p>

                <h2>Detailed Explanation</h2>
                <p><?= e($content['detail']) ?></p>

                <h2>Key Benefits</h2>
                <div class="benefits-grid">
                    <?php foreach ($content['benefits'] as $b): ?>
                    <div class="benefit-box reveal">
                        <h3><?= e($b['title']) ?></h3>
                        <p><?= e($b['text']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <h2>Scope of Work</h2>
                <ul>
                    <?php foreach ($content['scope'] as $item): ?>
                    <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>

                <h2>Applications</h2>
                <ul>
                    <?php foreach ($content['applications'] as $item): ?>
                    <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>

                <h2>Our Work Methodology</h2>
                <div class="feature-grid" style="grid-template-columns:1fr 1fr;margin-top:1rem">
                    <?php foreach ($content['method'] as $i => $step): ?>
                    <div class="feature-card reveal">
                        <div class="feature-card__num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></div>
                        <p><?= e($step) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>

                <h2>Frequently Asked Questions</h2>
                <div class="faq-list" style="margin-top:1rem">
                    <?php foreach ($content['faqs'] as $faq): ?>
                    <details class="faq-item">
                        <summary><?= e($faq['q']) ?></summary>
                        <div class="faq-item__body"><p><?= e($faq['a']) ?></p></div>
                    </details>
                    <?php endforeach; ?>
                </div>
            </div>

            <aside class="sidebar-card reveal">
                <h3>Related Services</h3>
                <div class="related-services">
                    <?php foreach ($content['related'] as $rel): ?>
                        <?php $rs = get_service($rel); if ($rs): ?>
                        <a href="<?= e(url($rs['slug'] . '.php')) ?>"><?= e($rs['title']) ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <h3>Enquire About This Service</h3>
                <p style="font-size:0.9rem;margin-bottom:1rem">Tell us about your project and we will respond with suitable next steps.</p>
                <a class="btn btn--gold" href="<?= e(whatsapp_link("Hello Mokshitha Associates, I am interested in {$service['title']}.")) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a>
                <a class="btn btn--primary" href="tel:<?= e(SITE_PHONE_TEL) ?>">Call <?= e(SITE_PHONE) ?></a>
                <a class="btn btn--outline" href="#service-enquiry">Send Enquiry Form</a>
            </aside>
        </div>
    </section>

    <section class="section section--alt" id="service-enquiry">
        <div class="container" style="max-width:820px">
            <div class="section-header section-header--center">
                <span class="section-eyebrow">Get in Touch</span>
                <h2>Request a Consultation</h2>
                <p>Share your requirements for <?= e($service['title']) ?>. Our team will review and respond.</p>
            </div>
            <?php render_enquiry_form(['enquiry' => $enquiry, 'selected_service' => $service['title'], 'id' => 'service-enquiry-form']); ?>
        </div>
    </section>

    <?php
    require __DIR__ . '/footer.php';
}
