<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/icons.php';

$currentPage = 'projects';
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Projects', 'url' => ''],
];
$seo = [
    'title' => 'Projects | Mokshitha Associates Engineering & Construction',
    'description' => 'Explore project types supported by Mokshitha Associates across residential, commercial, educational and industrial developments.',
    'canonical' => url('projects.php'),
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];

$projects = [
    ['img' => 'projects/project-1.jpg', 'cat' => 'Commercial', 'title' => 'Urban Commercial Building', 'desc' => 'Design and structural consultancy support for contemporary commercial built form.'],
    ['img' => 'projects/project-2.jpg', 'cat' => 'Residential', 'title' => 'Premium Residence Architecture', 'desc' => 'Architectural planning focused on comfort, light and efficient space use.'],
    ['img' => 'projects/project-3.jpg', 'cat' => 'Structural', 'title' => 'Multi-Storey Framing Study', 'desc' => 'Structural framing and analysis for multi-level building systems.'],
    ['img' => 'projects/project-4.jpg', 'cat' => 'Infrastructure', 'title' => 'Large Scale Built Environment', 'desc' => 'Engineering coordination for significant building massing and structure.'],
    ['img' => 'projects/project-5.jpg', 'cat' => 'Educational / Institutional', 'title' => 'Campus & Institutional Spaces', 'desc' => 'Planning support for durable educational and institutional facilities.'],
    ['img' => 'projects/project-6.jpg', 'cat' => 'Industrial', 'title' => 'Industrial Facility Works', 'desc' => 'Structural and construction-oriented support for industrial building needs.'],
];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background-image:url('<?= e(asset('images/projects/project-3.jpg')) ?>')">
    <div class="container">
        <p class="section-eyebrow" style="color:var(--gold-soft)">Projects</p>
        <h1>Project types we engineer and design</h1>
        <p>Representative work categories across residential, commercial, educational and industrial developments. Share your project brief for a tailored discussion.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header section-header--center reveal">
            <span class="section-eyebrow">Portfolio Focus</span>
            <h2>Buildings shaped by coordinated design and structure</h2>
            <p>We highlight project categories rather than invented case statistics—so the emphasis stays on capability and relevance.</p>
        </div>
        <div class="projects-grid">
            <?php foreach ($projects as $p): ?>
            <article class="project-card" style="aspect-ratio:auto;min-height:320px">
                <img src="<?= e(asset('images/' . $p['img'])) ?>" alt="<?= e($p['title']) ?>" width="700" height="480" loading="lazy" decoding="async">
                <div class="project-card__overlay">
                    <span><?= e($p['cat']) ?></span>
                    <h3><?= e($p['title']) ?></h3>
                    <p style="color:rgba(255,255,255,0.8);font-size:0.9rem;margin-top:0.35rem"><?= e($p['desc']) ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container text-center reveal">
        <h2>Have a project in planning?</h2>
        <p style="max-width:520px;margin:0.75rem auto 1.5rem">Whether you are starting a home, commercial block, campus building or industrial shed, we can advise on the right technical scope.</p>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn--primary">Start a Project Discussion</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
