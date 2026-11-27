<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/icons.php';

$currentPage = 'about';
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'About Us', 'url' => ''],
];
$seo = [
    'title' => 'About Mokshitha Associates | Engineering & Construction Consultancy',
    'description' => 'Learn about Mokshitha Associates – a professional consultancy for structural engineering, architectural design, planning, estimation and construction services.',
    'canonical' => url('about.php'),
    'og_image' => asset('images/hero/hero-about.jpg'),
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];
$preloadHero = 'images/hero/hero-about.jpg';

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background-image:url('<?= e(asset('images/hero/hero-about.jpg')) ?>')">
    <div class="container">
        <p class="section-eyebrow" style="color:var(--gold-soft)">About Us</p>
        <h1>Engineering consultancy with a builder’s sense of reality</h1>
        <p>Mokshitha Associates helps clients design, plan and deliver buildings with clarity—combining structural engineering discipline and practical project thinking.</p>
    </div>
</section>

<section class="section">
    <div class="container split">
        <div class="split__media reveal">
            <img src="<?= e(asset('images/about/office.jpg')) ?>" alt="Mokshitha Associates professional consultancy environment" width="800" height="600" loading="eager" decoding="async">
        </div>
        <div class="split__body reveal">
            <span class="section-eyebrow">Who We Are</span>
            <h2>A partner for design, structure and construction decisions</h2>
            <p>Mokshitha Associates is a professional services consultancy focused on buildings and related civil engineering needs. We support homeowners, developers, institutions and businesses who want dependable advice—from first concept through documentation and construction support.</p>
            <p>Our work spans structural engineering, architectural design, planning permissions support, estimation and BOQ, land survey, layout designing, property valuation, specialised RCC and steel design, seismic and wind analysis, software-aided design with ETABS and STAAD.Pro, and strengthening of existing structures.</p>
            <p>We do not inflate claims with invented awards or statistics. What we offer is careful engineering, clear communication and documentation that helps projects move forward with fewer surprises.</p>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">Our Approach</span>
            <h2>How we work with clients</h2>
        </div>
        <div class="feature-grid">
            <div class="feature-card reveal">
                <div class="feature-card__num">01</div>
                <h3>Listen First</h3>
                <p>We begin with your brief, site realities and constraints before recommending a technical path.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-card__num">02</div>
                <h3>Coordinate Disciplines</h3>
                <p>Architecture and structure are developed with construction practicality in mind from early stages.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-card__num">03</div>
                <h3>Document Clearly</h3>
                <p>Drawings, quantities and recommendations are presented so decisions are easier for all stakeholders.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-eyebrow">What Guides Us</span>
            <h2>Principles behind every engagement</h2>
        </div>
        <div class="why-grid">
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('shield', 20) ?></div>
                <div><h3>Safety over shortcuts</h3><p>Structural recommendations prioritise integrity and long-term performance.</p></div>
            </div>
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('ruler', 20) ?></div>
                <div><h3>Buildable detailing</h3><p>Designs must be understandable and executable on site, not only impressive on paper.</p></div>
            </div>
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('clipboard', 20) ?></div>
                <div><h3>Transparent scope</h3><p>We explain what is included, what depends on authorities, and what inputs we need from you.</p></div>
            </div>
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('users', 20) ?></div>
                <div><h3>Accessible communication</h3><p>Reach us by phone, WhatsApp or email for project discussions without unnecessary formality.</p></div>
            </div>
        </div>
    </div>
</section>

<section class="section section--navy">
    <div class="container text-center reveal">
        <span class="section-eyebrow">Contact</span>
        <h2>Discuss your project with our team</h2>
        <p style="max-width:560px;margin:0.75rem auto 1.75rem">Call <?= e(SITE_PHONE) ?> or write to <?= e(SITE_EMAIL) ?> to start a consultation.</p>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn--gold">Contact Mokshitha Associates</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
