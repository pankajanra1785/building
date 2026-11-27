<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/enquiry-handler.php';

$enquiry = process_enquiry();
$currentPage = 'contact';
$breadcrumbs = [
    ['name' => 'Home', 'url' => url() . '/'],
    ['name' => 'Contact', 'url' => ''],
];
$seo = [
    'title' => 'Contact Mokshitha Associates | Consultation & Enquiry',
    'description' => 'Contact Mokshitha Associates for structural engineering, architectural design and construction consultancy. Call +91 99086 78243 or email mokshithaassociates7@gmail.com.',
    'canonical' => url('contact.php'),
];
$pageSchemas = [organization_schema(), breadcrumb_schema($breadcrumbs)];

require __DIR__ . '/includes/header.php';
render_breadcrumbs($breadcrumbs);
?>

<section class="page-hero" style="background-image:url('<?= e(asset('images/cta-bg.jpg')) ?>')">
    <div class="container">
        <p class="section-eyebrow" style="color:var(--gold-soft)">Contact</p>
        <h1>Let’s discuss your project</h1>
        <p>Reach Mokshitha Associates by phone, WhatsApp or email. Share your requirements through the enquiry form below.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-info-card reveal">
            <h2>Contact details</h2>
            <p>We respond to genuine project enquiries with practical next steps for design, engineering or construction support.</p>
            <div class="contact-row">
                <div class="contact-row__icon"><?= icon('phone', 18) ?></div>
                <div>
                    <strong>Phone / WhatsApp</strong>
                    <a href="tel:<?= e(SITE_PHONE_TEL) ?>"><?= e(SITE_PHONE) ?></a><br>
                    <a href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer">Open WhatsApp chat</a>
                </div>
            </div>
            <div class="contact-row">
                <div class="contact-row__icon"><?= icon('mail', 18) ?></div>
                <div>
                    <strong>Email</strong>
                    <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
                </div>
            </div>
            <div class="contact-row">
                <div class="contact-row__icon"><?= icon('map-pin', 18) ?></div>
                <div>
                    <strong>Address</strong>
                    <a href="<?= e(SITE_ADDRESS_MAP) ?>" target="_blank" rel="noopener noreferrer"><?= e(SITE_ADDRESS) ?></a>
                </div>
            </div>
            <div class="contact-row">
                <div class="contact-row__icon"><?= icon('building-2', 18) ?></div>
                <div>
                    <strong>Business</strong>
                    <span><?= e(SITE_NAME) ?><br><?= e(SITE_TAGLINE) ?></span>
                </div>
            </div>
        </div>
        <div class="reveal" id="contact-form">
            <div class="section-header" style="margin-bottom:1.25rem">
                <span class="section-eyebrow">Enquiry Form</span>
                <h2 style="font-size:1.85rem">Send us your requirements</h2>
            </div>
            <?php render_enquiry_form(['enquiry' => $enquiry, 'id' => 'contact-enquiry', 'action' => url('contact.php') . '#contact-form']); ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
