<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/enquiry-handler.php';

$enquiry = process_enquiry();
$currentPage = 'home';
$services = get_services();
$preloadHero = 'images/hero/hero-main.jpg';

$homeFaqs = [
    ['q' => 'What services does Mokshitha Associates provide?', 'a' => 'We provide structural engineering including RCC structure, steel structures, industrial structures, precast/PT/prestress, sub structures and bridge design, plus architectural designs, planning permissions, estimation and BOQ, construction, land survey, layout designing, property valuation, seismic and wind analysis, ETABS/STAAD.Pro design, and building testing with structural strengthening.'],
    ['q' => 'Do you work on residential as well as commercial projects?', 'a' => 'Yes. We support residential, commercial, educational and industrial projects with design and engineering consultancy suited to each building type.'],
    ['q' => 'How can I request a consultation?', 'a' => 'Call or WhatsApp +91 99086 78243, email mokshithaassociates7@gmail.com, or submit the enquiry form on this website with your project details.'],
    ['q' => 'Do you use ETABS and STAAD.Pro?', 'a' => 'Yes. Where project complexity requires it, we use ETABS and STAAD.Pro along with IS code checks for structural analysis and design.'],
    ['q' => 'Can you help with existing building problems?', 'a' => 'Yes. We assess structural concerns and advise on testing, repair and strengthening strategies for existing buildings.'],
];

$seo = [
    'title' => 'Building Construction Company in Badangpet Hyderabad | House Construction | Mokshitha Associates',
    'description' => 'Mokshitha Associates is a building construction company in Badangpet, Hyderabad offering house construction, residential building construction, architectural design, structural engineering, estimation and turnkey building support.',
    'canonical' => url() . '/',
    'og_image' => asset('images/hero/hero-main.jpg'),
    'keywords' => 'building construction company Hyderabad, house construction Badangpet, building contractors Hyderabad, residential building construction, home construction Hyderabad, villa construction, architectural design, structural engineering, Mokshitha Associates',
];
$pageSchemas = [
    organization_schema(),
    website_schema(),
    faq_schema($homeFaqs),
];

require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero__media">
        <video
            class="hero__video"
            autoplay
            muted
            loop
            playsinline
            webkit-playsinline
            preload="auto"
            poster="<?= e(asset('images/hero/hero-main.jpg')) ?>"
            aria-hidden="true"
        >
            <source src="<?= e(asset('videos/hero.mp4')) ?>" type="video/mp4">
        </video>
        <img
            class="hero__fallback"
            src="<?= e(asset('images/hero/hero-main.jpg')) ?>"
            alt="Engineering professionals reviewing a modern commercial building project"
            width="1920"
            height="1080"
            decoding="async"
        >
    </div>
    <div class="hero__overlay" aria-hidden="true"></div>
    <div class="hero__shape hero__shape--left" aria-hidden="true"></div>
    <div class="hero__shape hero__shape--bottom" aria-hidden="true"></div>

    <div class="hero__inner">
        <div class="container hero__layout">
            <div class="hero__content">
                <p class="hero__eyebrow">Building Construction · House Construction · Architecture</p>
                <h1>
                    <span class="hero__title-line">Building Construction</span>
                    <span class="hero__title-line">Done Right.</span>
                    <span class="hero__title-line hero__title-line--accent">Homes Built with Engineering.</span>
                </h1>
                <p class="hero__lead">Mokshitha Associates is a building construction company in Badangpet, Hyderabad — delivering house construction, residential &amp; commercial building construction, architectural design, structural engineering and estimation for lasting results.</p>
                <div class="hero__actions">
                    <a href="<?= e(url('services.php')) ?>" class="btn btn--gold btn--lg btn--pill">Explore Our Services <span aria-hidden="true">→</span></a>
                    <a href="<?= e(url('contact.php')) ?>" class="btn btn--ghost btn--lg btn--pill">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Request a Consultation
                    </a>
                </div>
            </div>
        </div>

        <div class="hero__meta-bar">
            <div class="container hero__meta">
                <a class="hero__meta-item" href="tel:<?= e(SITE_PHONE_TEL) ?>">
                    <span class="hero__meta-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    </span>
                    <span>
                        <strong>Call / WhatsApp</strong>
                        <span class="hero__meta-value"><?= e(SITE_PHONE) ?></span>
                    </span>
                </a>
                <a class="hero__meta-item" href="mailto:<?= e(SITE_EMAIL) ?>">
                    <span class="hero__meta-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </span>
                    <span>
                        <strong>Email</strong>
                        <span class="hero__meta-value"><?= e(SITE_EMAIL) ?></span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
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
                    <img src="<?= e(asset('images/about/office.jpg')) ?>" alt="Mokshitha Associates professional office and consultancy workspace" width="800" height="640" loading="lazy" decoding="async">
                </div>
                <div class="about-frame__secondary">
                    <img src="<?= e(asset('images/about/team-work.jpg')) ?>" alt="Engineering team reviewing structural plans on site" width="420" height="320" loading="lazy" decoding="async">
                </div>
                <div class="about-badge">
                    <span class="about-badge__icon"><?= icon('handshake', 22) ?></span>
                    <span class="about-badge__text">Trusted<br>Partner</span>
                </div>
            </div>
        </div>

        <div class="about-preview__content reveal">
            <p class="about-preview__eyebrow"><span>About Mokshitha</span></p>
            <h2>A consultancy built around <em>clear engineering</em> and <em>dependable delivery</em>.</h2>
            <p class="about-preview__lead">We combine architectural thinking with structural discipline so every project is safe, efficient and ready for construction — with clear communication and documentation your team can trust.</p>
            <ul class="about-features">
                <li>
                    <span class="about-features__ico"><?= icon('settings', 20) ?></span>
                    <span>Expertise in Structural Engineering</span>
                </li>
                <li>
                    <span class="about-features__ico"><?= icon('building-2', 20) ?></span>
                    <span>Innovative Architectural Designs</span>
                </li>
                <li>
                    <span class="about-features__ico"><?= icon('shield-check', 20) ?></span>
                    <span>Quality &amp; Reliability</span>
                </li>
                <li>
                    <span class="about-features__ico"><?= icon('users', 20) ?></span>
                    <span>Client-Centric Approach</span>
                </li>
            </ul>
            <a href="<?= e(url('about.php')) ?>" class="btn-learn">
                Learn More
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <div class="about-preview__swoosh" aria-hidden="true">
        <svg viewBox="0 0 480 130" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 86 C110 18 190 118 300 58 C370 22 420 42 480 20 L480 130 L0 130 Z" fill="#0B1F3A"/>
            <path d="M0 86 C110 18 190 118 300 58 C370 22 420 42 480 20" fill="none" stroke="#F0A500" stroke-width="4"/>
        </svg>
    </div>
</section>

<!-- CORE SERVICES -->
<section class="services-showcase">
    <div class="services-showcase__bg" aria-hidden="true">
        <img src="<?= e(asset('images/services/services-bg.jpg')) ?>" alt="" width="1920" height="1080" loading="lazy" decoding="async">
        <span class="services-showcase__veil"></span>
    </div>

    <div class="container">
        <div class="services-showcase__head reveal">
            <span class="services-badge">Our Services</span>
            <h2>End-to-end <em>Engineering &amp; Construction</em> Support</h2>
            <p>Explore our comprehensive range of consultancy services to help you plan, design, and build a better tomorrow.</p>
        </div>

        <div class="services-showcase__grid">
            <?php $i = 0; foreach ($services as $svc): if ($i++ >= 6) break;
                $waMsg = 'Hello Mokshitha Associates, I am interested in ' . $svc['title'] . '.';
            ?>
            <article class="svc-card reveal">
                <div class="svc-card__media">
                    <img src="<?= e(asset('images/' . $svc['image'])) ?>" alt="<?= e($svc['title']) ?>" width="600" height="375" loading="lazy" decoding="async">
                </div>
                <div class="svc-card__icon" aria-hidden="true"><?= icon($svc['icon'], 22) ?></div>
                <div class="svc-card__body">
                    <h3><?= e($svc['title']) ?></h3>
                    <p><?= e($svc['short']) ?></p>
                    <div class="svc-card__actions">
                        <a class="svc-btn svc-btn--navy" href="<?= e(url($svc['slug'] . '.php')) ?>">
                            View Details
                            <span aria-hidden="true">→</span>
                        </a>
                        <a class="svc-btn svc-btn--wa" href="<?= e(whatsapp_link($waMsg)) ?>" target="_blank" rel="noopener noreferrer">
                            <?= icon('whatsapp', 15) ?>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="services-showcase__cta">
            <a href="<?= e(url('services.php')) ?>" class="svc-all-btn">
                View All Services
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>

    <div class="services-showcase__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 48 C240 10 420 80 720 42 C1020 8 1260 58 1440 28 L1440 90 L0 90 Z" fill="#0B1F3A"/>
            <path d="M0 48 C240 10 420 80 720 42 C1020 8 1260 58 1440 28" fill="none" stroke="#F0A500" stroke-width="4"/>
        </svg>
    </div>
</section>

<!-- STRUCTURAL EXCELLENCE -->
<section class="struct-x">
    <div class="struct-x__bg" aria-hidden="true">
        <img src="<?= e(asset('images/services/structural-bg.jpg')) ?>" alt="" width="1920" height="1080" loading="lazy" decoding="async">
        <span class="struct-x__veil"></span>
    </div>
    <span class="struct-x__corner" aria-hidden="true"></span>

    <div class="container struct-x__grid">
        <div class="struct-x__content reveal">
            <p class="struct-x__eyebrow"><span>Structural Engineering Excellence</span></p>
            <h2>Structures designed for <em>safety, efficiency</em> and lasting <em>performance</em>.</h2>
            <p class="struct-x__lead">Our structural engineering services cover framing concepts, analysis, RCC and steel design, foundation recommendations and detailing aligned with IS code principles. Where required, we use ETABS and STAAD.Pro for gravity, seismic and wind studies.</p>

            <ul class="struct-x__list">
                <li>
                    <span class="struct-x__ico"><?= icon('shield-check', 18) ?></span>
                    <span>Safety &amp; Reliability</span>
                </li>
                <li>
                    <span class="struct-x__ico"><?= icon('settings', 18) ?></span>
                    <span>Advanced Analysis</span>
                </li>
                <li>
                    <span class="struct-x__ico"><?= icon('code', 18) ?></span>
                    <span>Code Compliant Design</span>
                </li>
                <li>
                    <span class="struct-x__ico"><?= icon('layout', 18) ?></span>
                    <span>Durable Structures</span>
                </li>
            </ul>

            <a href="<?= e(url('structural-engineering.php')) ?>" class="struct-x__btn">
                Structural Engineering Services
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="struct-x__visual reveal">
            <div class="struct-x__frame">
                <span class="struct-x__accent struct-x__accent--tl" aria-hidden="true"></span>
                <span class="struct-x__accent struct-x__accent--br" aria-hidden="true"></span>
                <img src="<?= e(asset('images/services/structural-engineer.jpg')) ?>" alt="Structural engineer reviewing a 3D building analysis model" width="800" height="600" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>

<!-- ARCHITECTURAL -->
<section class="arch-band">
    <div class="container arch-band__grid">
        <div class="arch-band__content reveal">
            <p class="arch-band__eyebrow"><span>Architectural Design &amp; Planning</span></p>
            <h2>Spaces planned for function, comfort and <em>approvals readiness</em></h2>
            <p class="arch-band__lead">We develop architectural designs that respect lifestyle or business needs while remaining practical for structure, budget and statutory planning. From concept layouts to coordinated drawings, the focus stays on clarity and buildability.</p>
            <div class="arch-band__actions">
                <a href="<?= e(url('architectural-designs.php')) ?>" class="arch-btn arch-btn--navy">
                    Architectural Design Services
                    <span aria-hidden="true">→</span>
                </a>
                <a href="<?= e(url('planning-permissions.php')) ?>" class="arch-btn arch-btn--outline">
                    Planning &amp; Permissions
                </a>
            </div>
        </div>
        <div class="arch-band__visual reveal">
            <div class="arch-band__frame">
                <span class="arch-band__accent" aria-hidden="true"></span>
                <img src="<?= e(asset('images/services/architectural.jpg')) ?>" alt="Modern residential architectural design" width="960" height="720" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>

<!-- CONSTRUCTION -->
<section class="build-flow" aria-labelledby="build-flow-title">
    <div class="build-flow__sky" aria-hidden="true"></div>
    <div class="build-flow__wire" aria-hidden="true">
        <svg viewBox="0 0 420 360" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M40 300 L210 70 L380 300 Z" stroke="currentColor" stroke-width="1.4"/>
            <path d="M90 300 V190 H330 V300" stroke="currentColor" stroke-width="1.2"/>
            <path d="M140 300 V230 H200 V300 M220 300 V210 H290 V300" stroke="currentColor" stroke-width="1.1"/>
            <path d="M160 160 H260 M180 140 H240 M200 120 H220" stroke="currentColor" stroke-width="1"/>
            <path d="M210 70 V40 M190 55 H230" stroke="currentColor" stroke-width="1.2"/>
            <circle cx="210" cy="95" r="10" stroke="currentColor" stroke-width="1"/>
            <path d="M60 320 H360 M80 335 H340" stroke="currentColor" stroke-width="1" stroke-dasharray="4 6"/>
        </svg>
    </div>
    <div class="build-flow__villa" aria-hidden="true">
        <img src="<?= e(asset('images/services/construction-villa.jpg')) ?>" alt="" width="900" height="700" loading="lazy" decoding="async">
    </div>
    <div class="build-flow__wash" aria-hidden="true"></div>
    <div class="build-flow__frame build-flow__frame--tl" aria-hidden="true"></div>
    <div class="build-flow__frame build-flow__frame--br" aria-hidden="true"></div>

    <div class="container build-flow__inner">
        <div class="build-flow__head reveal">
            <div class="build-flow__badge" aria-hidden="true"><?= icon('hard-hat', 22) ?></div>
            <p class="build-flow__eyebrow">Construction Services</p>
            <h2 id="build-flow-title">Built on <em>Precision.</em> <em>Driven by Engineering.</em></h2>
            <p>Every build is executed with technical precision — from drawing-led site work to quality checkpoints, cost control and safety compliance.</p>
        </div>

        <div class="build-flow__track">
            <article class="build-card reveal">
                <span class="build-card__num">01</span>
                <div class="build-card__ico"><?= icon('layout', 22) ?></div>
                <h3>Drawing-Led Execution</h3>
                <p>Site works follow coordinated architectural and structural drawings for accurate on-ground delivery.</p>
                <div class="build-card__media">
                    <img src="<?= e(asset('images/services/planning.jpg')) ?>" alt="Drawing-led construction planning" width="400" height="240" loading="lazy" decoding="async">
                </div>
            </article>
            <article class="build-card reveal">
                <span class="build-card__num">02</span>
                <div class="build-card__ico"><?= icon('hard-hat', 22) ?></div>
                <h3>Quality Control</h3>
                <p>Foundations, reinforcement and casting stages receive focused supervision and inspection attention.</p>
                <div class="build-card__media">
                    <img src="<?= e(asset('images/services/construction.jpg')) ?>" alt="On-site quality control" width="400" height="240" loading="lazy" decoding="async">
                </div>
            </article>
            <article class="build-card reveal">
                <span class="build-card__num">03</span>
                <div class="build-card__ico"><?= icon('calculator', 22) ?></div>
                <h3>Cost &amp; Budget Control</h3>
                <p>Estimation and BOQ inputs help keep procurement, quantities and variations under clear control.</p>
                <div class="build-card__media">
                    <img src="<?= e(asset('images/services/estimation.jpg')) ?>" alt="Cost and budget control" width="400" height="240" loading="lazy" decoding="async">
                </div>
            </article>
            <article class="build-card reveal">
                <span class="build-card__num">04</span>
                <div class="build-card__ico"><?= icon('shield-check', 22) ?></div>
                <h3>Safety &amp; Compliance</h3>
                <p>Critical stages are approached with inspection discipline, safety awareness and site communication.</p>
                <div class="build-card__media">
                    <img src="<?= e(asset('images/services/structural.jpg')) ?>" alt="Safety and compliance on site" width="400" height="240" loading="lazy" decoding="async">
                </div>
            </article>
        </div>

        <div class="build-flow__cta">
            <a href="<?= e(url('construction.php')) ?>" class="build-flow__btn">
                Explore Our Construction Services
                <span class="build-flow__btn-arrow" aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

<!-- SECTORS -->
<section class="industries-x">
    <div class="container">
        <div class="industries-x__head reveal">
            <p class="industries-x__eyebrow"><span>Industries We Serve</span></p>
            <h2>Industries We <em>Serve</em></h2>
            <p>Tailored consultancy across the building types that shape communities and businesses.</p>
        </div>
        <div class="industries-x__grid">
            <a class="ind-card reveal" href="<?= e(url('project-types.php')) ?>">
                <img src="<?= e(asset('images/projects/project-2.jpg')) ?>" alt="Residential architecture project" width="500" height="650" loading="lazy" decoding="async">
                <span class="ind-card__meta">
                    <?= icon('building-2', 18) ?>
                    Residential
                </span>
            </a>
            <a class="ind-card reveal" href="<?= e(url('project-types.php')) ?>">
                <img src="<?= e(asset('images/projects/project-1.jpg')) ?>" alt="Commercial building project" width="500" height="650" loading="lazy" decoding="async">
                <span class="ind-card__meta">
                    <?= icon('columns', 18) ?>
                    Commercial
                </span>
            </a>
            <a class="ind-card reveal" href="<?= e(url('project-types.php')) ?>">
                <img src="<?= e(asset('images/projects/project-5.jpg')) ?>" alt="Educational facility project" width="500" height="650" loading="lazy" decoding="async">
                <span class="ind-card__meta">
                    <?= icon('landmark', 18) ?>
                    Educational
                </span>
            </a>
            <a class="ind-card reveal" href="<?= e(url('project-types.php')) ?>">
                <img src="<?= e(asset('images/projects/project-6.jpg')) ?>" alt="Industrial building project" width="500" height="650" loading="lazy" decoding="async">
                <span class="ind-card__meta">
                    <?= icon('crane', 18) ?>
                    Industrial
                </span>
            </a>
        </div>
    </div>
</section>

<!-- PROCESS -->
<section class="section section--navy">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">Our Work Process</span>
            <h2>A clear path from brief to built outcome</h2>
            <p>Simple stages, disciplined engineering and transparent communication at every step.</p>
        </div>
        <div class="process-steps">
            <div class="process-step">
                <h3>Brief &amp; Site Understanding</h3>
                <p>We review your requirements, documents and site context before recommending a scope.</p>
            </div>
            <div class="process-step">
                <h3>Concept &amp; Engineering</h3>
                <p>Architectural planning and structural strategy are developed together for buildability.</p>
            </div>
            <div class="process-step">
                <h3>Documentation</h3>
                <p>Drawings, estimates and permission-ready packages are prepared with clarity.</p>
            </div>
            <div class="process-step">
                <h3>Execution Support</h3>
                <p>Construction guidance, clarifications and quality focus continue where engaged.</p>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE -->
<section class="section section--alt">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-eyebrow">Why Choose Mokshitha Associates</span>
            <h2>Engineering judgement with practical delivery</h2>
            <p>Clients choose us for clarity, coordination and responsible technical advice.</p>
        </div>
        <div class="why-grid">
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('layers', 20) ?></div>
                <div>
                    <h3>Multi-Discipline Coverage</h3>
                    <p>Architecture, structure, estimation, survey and construction support under one consultancy.</p>
                </div>
            </div>
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('ruler', 20) ?></div>
                <div>
                    <h3>Buildable Detailing</h3>
                    <p>Designs are prepared with site execution in mind, reducing ambiguity for contractors.</p>
                </div>
            </div>
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('shield', 20) ?></div>
                <div>
                    <h3>Safety-Led Decisions</h3>
                    <p>Structural recommendations prioritise stability, durability and code-aware practice.</p>
                </div>
            </div>
            <div class="why-item reveal">
                <div class="why-item__icon"><?= icon('users', 20) ?></div>
                <div>
                    <h3>Direct Communication</h3>
                    <p>Speak with the team on phone or WhatsApp for prompt project discussions.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED PROJECTS -->
<section class="section">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">Featured Projects</span>
            <h2>Work that reflects our design and engineering focus</h2>
            <p>A selection of project types we support across residential, commercial and institutional developments.</p>
        </div>
        <div class="projects-grid">
            <article class="project-card">
                <img src="<?= e(asset('images/projects/project-1.jpg')) ?>" alt="Contemporary commercial building facade" width="700" height="525" loading="lazy" decoding="async">
                <div class="project-card__overlay">
                    <span>Commercial</span>
                    <h3>Urban Commercial Development</h3>
                </div>
            </article>
            <article class="project-card">
                <img src="<?= e(asset('images/projects/project-2.jpg')) ?>" alt="Premium residential architecture" width="700" height="525" loading="lazy" decoding="async">
                <div class="project-card__overlay">
                    <span>Residential</span>
                    <h3>Modern Residence Design</h3>
                </div>
            </article>
            <article class="project-card">
                <img src="<?= e(asset('images/projects/project-3.jpg')) ?>" alt="Large scale building structure" width="700" height="525" loading="lazy" decoding="async">
                <div class="project-card__overlay">
                    <span>Structural</span>
                    <h3>Multi-Storey Framing Consultancy</h3>
                </div>
            </article>
        </div>
        <div class="section-actions">
            <a href="<?= e(url('projects.php')) ?>" class="btn btn--outline">View Projects</a>
        </div>
    </div>
</section>

<!-- QUALITY -->
<section class="section section--navy">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">Quality &amp; Safety Commitment</span>
            <h2>Built on responsible engineering practice</h2>
            <p>We treat every drawing and site recommendation as a decision that affects safety and long-term performance.</p>
        </div>
        <div class="quality-strip">
            <div class="quality-item">
                <?= icon('clipboard', 32) ?>
                <h3>Documented Design</h3>
                <p>Clear drawings and assumptions so stakeholders share the same technical understanding.</p>
            </div>
            <div class="quality-item">
                <?= icon('shield-check', 32) ?>
                <h3>Code Awareness</h3>
                <p>IS code principles guide structural checks for strength and serviceability.</p>
            </div>
            <div class="quality-item">
                <?= icon('hard-hat', 32) ?>
                <h3>Site Responsibility</h3>
                <p>Critical construction stages are approached with inspection discipline and safety awareness.</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section section--alt">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">FAQs</span>
            <h2>Frequently asked questions</h2>
            <p>Quick answers to common questions about our consultancy services.</p>
        </div>
        <div class="faq-list">
            <?php foreach ($homeFaqs as $faq): ?>
            <details class="faq-item">
                <summary><?= e($faq['q']) ?></summary>
                <div class="faq-item__body"><p><?= e($faq['a']) ?></p></div>
            </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container">
        <div class="cta-banner" style="background-image:url('<?= e(asset('images/cta-bg.jpg')) ?>')">
            <h2>Let’s engineer your next project with clarity</h2>
            <p>Share your site details and requirements. We will guide you on the right mix of design, structural engineering and construction support.</p>
            <div class="cta-banner__actions">
                <a href="<?= e(url('contact.php')) ?>" class="btn btn--gold btn--lg">Request a Consultation</a>
                <a href="<?= e(whatsapp_link()) ?>" class="btn btn--outline-light btn--lg" target="_blank" rel="noopener noreferrer">WhatsApp Now</a>
            </div>
        </div>
    </div>
</section>

<!-- ENQUIRY -->
<section class="section section--alt" id="enquiry">
    <div class="container contact-grid">
        <div class="contact-info-card reveal">
            <h2>Start your enquiry</h2>
            <p>Tell us about your project. Prefer messaging? Use WhatsApp for a faster conversation.</p>
            <div class="contact-row">
                <div class="contact-row__icon"><?= icon('phone', 18) ?></div>
                <div>
                    <strong>Phone / WhatsApp</strong>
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
            <a href="<?= e(whatsapp_link()) ?>" class="btn btn--gold" style="margin-top:1.5rem;width:100%" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a>
        </div>
        <div class="reveal">
            <?php render_enquiry_form(['enquiry' => $enquiry, 'id' => 'home-enquiry', 'action' => url() . '/#enquiry']); ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
