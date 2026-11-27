<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$currentPage = 'privacy';
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Privacy Policy', 'url' => ''],
];
$seo = [
    'title' => 'Privacy Policy | Mokshitha Associates',
    'description' => 'Privacy policy for the Mokshitha Associates website explaining how enquiry information is handled.',
    'canonical' => url('privacy-policy.php'),
    'robots' => 'index, follow',
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background:var(--navy)">
    <div class="container">
        <h1>Privacy Policy</h1>
        <p>How Mokshitha Associates handles information submitted through this website.</p>
    </div>
</section>

<section class="section">
    <div class="container prose">
        <p>This Privacy Policy describes how Mokshitha Associates (“we”, “us”) collects and uses information when you interact with our website and enquiry channels. Last updated: <?= date('F Y') ?>.</p>

        <h2>Information we collect</h2>
        <p>When you submit an enquiry form, you may provide your name, phone number, email address, selected service and message content. If you contact us by phone, WhatsApp or email, we receive the information you choose to share in that conversation.</p>

        <h2>How we use information</h2>
        <p>We use enquiry details to respond to your request, understand project requirements and, where relevant, follow up regarding our professional services. We do not sell personal information.</p>

        <h2>WhatsApp and email</h2>
        <p>If you continue an enquiry on WhatsApp or email, your messages are processed through those platforms under their respective terms and privacy practices, in addition to our handling of the conversation content.</p>

        <h2>Cookies and technical data</h2>
        <p>This website may use essential session mechanisms required for form security (such as CSRF protection). We do not use invasive tracking for advertising. Server logs maintained by hosting providers may record standard technical data such as IP address and browser type.</p>

        <h2>Data retention</h2>
        <p>Enquiry information is retained as long as needed to respond to your request and maintain ordinary business records, unless a longer retention period is required for legal reasons.</p>

        <h2>Your choices</h2>
        <p>You may contact us to update or clarify information you have shared, or to ask questions about this policy, using the contact details below.</p>

        <h2>Contact</h2>
        <p>Email: <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a><br>
        Phone / WhatsApp: <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE) ?></a></p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
