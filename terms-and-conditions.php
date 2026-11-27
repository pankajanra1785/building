<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$currentPage = 'terms';
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Terms & Conditions', 'url' => ''],
];
$seo = [
    'title' => 'Terms and Conditions | Mokshitha Associates',
    'description' => 'Terms and conditions for use of the Mokshitha Associates website and general service engagement information.',
    'canonical' => url('terms-and-conditions.php'),
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background:var(--navy)">
    <div class="container">
        <h1>Terms &amp; Conditions</h1>
        <p>Please read these terms before using this website or submitting an enquiry.</p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <p>By accessing the Mokshitha Associates website, you agree to the following terms. Last updated: <?= date('F Y') ?>.</p>

        <h2>Website purpose</h2>
        <p>This website provides information about our professional services in structural engineering, architectural design, construction consultancy and related offerings. Content is for general information and does not automatically create a professional engagement.</p>

        <h2>No guarantee of outcomes</h2>
        <p>Statutory approvals, project timelines, costs and construction outcomes depend on many factors outside our sole control, including authority decisions, site conditions, contractor performance and client choices. We do not guarantee approvals, rankings, specific costs or project results through website statements alone.</p>

        <h2>Enquiries and proposals</h2>
        <p>Submitting an enquiry invites us to respond. A formal scope, fees and deliverables—if agreed—will be confirmed separately in writing before professional work begins.</p>

        <h2>Intellectual property</h2>
        <p>Website text, branding, layout and original graphics are protected. You may not copy substantial content for commercial reuse without permission. The company logo remains the property of its rightful owner.</p>

        <h2>Accuracy of information</h2>
        <p>We aim to keep service descriptions accurate, but website content may be updated without notice. For project-critical decisions, please confirm details directly with our team.</p>

        <h2>Third-party links and tools</h2>
        <p>Links to WhatsApp, phone diallers or external resources are provided for convenience. Their availability and policies are governed by those providers.</p>

        <h2>Limitation of liability</h2>
        <p>To the fullest extent permitted by law, Mokshitha Associates is not liable for indirect losses arising solely from use of this website. Professional liability, where applicable, is governed by the terms of a specific service engagement.</p>

        <h2>Contact</h2>
        <p>For questions about these terms, contact <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a> or call <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE) ?></a>.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
