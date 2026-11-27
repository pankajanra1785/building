<?php
declare(strict_types=1);
require_once __DIR__ . '/icons.php';
$servicesFooter = array_slice(get_services(), 0, 8, true);
?>
    </main>

    <footer class="site-footer">
        <div class="footer-cta">
            <div class="container footer-cta__inner">
                <div class="footer-cta__copy">
                    <p class="footer-cta__eyebrow">Let’s Build Together</p>
                    <h2>Ready to discuss your next project?</h2>
                    <p>Speak with our engineering team for structural, architectural and construction guidance.</p>
                </div>
                <div class="footer-cta__actions">
                    <a href="<?= e(url('contact.php')) ?>" class="footer-btn footer-btn--gold">
                        Request a Consultation
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="<?= e(whatsapp_link()) ?>" class="footer-btn footer-btn--ghost" target="_blank" rel="noopener noreferrer">
                        <?= icon('whatsapp', 16) ?>
                        WhatsApp Now
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-main">
            <div class="container footer-grid">
                <div class="footer-col footer-col--brand">
                    <a href="<?= e(url()) ?>/" class="footer-brand">
                        <img src="<?= e(asset('images/logo.png')) ?>" alt="<?= e(SITE_NAME) ?>" width="200" height="66" loading="lazy" decoding="async">
                    </a>
                    <p class="footer-about">Mokshitha Associates delivers structural engineering, architectural design, planning, estimation and construction consultancy for residential, commercial, educational and industrial developments.</p>
                    <div class="footer-contact">
                        <a class="footer-contact__item footer-contact__item--address" href="<?= e(SITE_ADDRESS_MAP) ?>" target="_blank" rel="noopener noreferrer">
                            <span class="footer-contact__ico"><?= icon('map-pin', 16) ?></span>
                            <span><?= e(SITE_ADDRESS) ?></span>
                        </a>
                        <a class="footer-contact__item" href="tel:<?= e(SITE_PHONE_TEL) ?>">
                            <span class="footer-contact__ico"><?= icon('phone', 16) ?></span>
                            <span><?= e(SITE_PHONE) ?></span>
                        </a>
                        <a class="footer-contact__item" href="mailto:<?= e(SITE_EMAIL) ?>">
                            <span class="footer-contact__ico"><?= icon('mail', 16) ?></span>
                            <span><?= e(SITE_EMAIL) ?></span>
                        </a>
                        <a class="footer-contact__item" href="<?= e(SITE_WHATSAPP_URL) ?>" target="_blank" rel="noopener noreferrer">
                            <span class="footer-contact__ico"><?= icon('whatsapp', 16) ?></span>
                            <span>WhatsApp Enquiry</span>
                        </a>
                    </div>
                    <div class="footer-social" aria-label="Social media">
                        <a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg></a>
                        <a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/></svg></a>
                        <a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.5 31.5 0 0 0 0 12a31.5 31.5 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.5 31.5 0 0 0 24 12a31.5 31.5 0 0 0-.5-5.8zM9.75 15.5v-7l6.5 3.5-6.5 3.5z"/></svg></a>
                        <a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?= e(url()) ?>/">Home</a></li>
                        <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
                        <li><a href="<?= e(url('services.php')) ?>">All Services</a></li>
                        <li><a href="<?= e(url('projects.php')) ?>">Projects</a></li>
                        <li><a href="<?= e(location_url()) ?>">Locations</a></li>
                        <li><a href="<?= e(url('contact.php')) ?>">Contact</a></li>
                        <li><a href="<?= e(url('sitemap.php')) ?>">Sitemap</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading">Services</h3>
                    <ul class="footer-links">
                        <?php foreach ($servicesFooter as $svc): ?>
                        <li><a href="<?= e(url($svc['slug'] . '.php')) ?>"><?= e($svc['title']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="footer-col footer-col--touch">
                    <h3 class="footer-heading">Get in Touch</h3>
                    <p class="footer-note">Share your project brief and we will guide you on the right next steps for design, engineering or construction support.</p>
                    <a href="tel:<?= e(SITE_PHONE_TEL) ?>" class="footer-hotline">
                        <span class="footer-hotline__label">Call / WhatsApp</span>
                        <strong><?= e(SITE_PHONE) ?></strong>
                    </a>
                    <ul class="footer-legal">
                        <li><a href="<?= e(url('privacy-policy.php')) ?>">Privacy Policy</a></li>
                        <li><a href="<?= e(url('terms-and-conditions.php')) ?>">Terms &amp; Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom__inner">
                <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
                <p class="footer-bottom__tag"><?= e(SITE_TAGLINE) ?></p>
            </div>
        </div>
    </footer>

    <?php require __DIR__ . '/whatsapp.php'; ?>

    <?php
    $tabHome = ($currentPage ?? '') === 'home';
    $tabServices = str_starts_with((string) ($currentPage ?? ''), 'service') || ($currentPage ?? '') === 'services';
    $tabProjects = ($currentPage ?? '') === 'projects';
    $tabContact = ($currentPage ?? '') === 'contact';
    ?>
    <nav class="app-tabbar" aria-label="Mobile app navigation">
        <a class="app-tab <?= $tabHome ? 'is-active' : '' ?>" href="<?= e(url()) ?>/">
            <span class="app-tab__ico"><?= icon('home', 22) ?></span>
            <span class="app-tab__label">Home</span>
        </a>
        <a class="app-tab <?= $tabServices ? 'is-active' : '' ?>" href="<?= e(url('services.php')) ?>">
            <span class="app-tab__ico"><?= icon('grid', 22) ?></span>
            <span class="app-tab__label">Services</span>
        </a>
        <a class="app-tab app-tab--fab" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <span class="app-tab__fab"><?= icon('whatsapp', 26) ?></span>
            <span class="app-tab__label">WhatsApp</span>
        </a>
        <a class="app-tab <?= $tabProjects ? 'is-active' : '' ?>" href="<?= e(url('projects.php')) ?>">
            <span class="app-tab__ico"><?= icon('folder', 22) ?></span>
            <span class="app-tab__label">Projects</span>
        </a>
        <a class="app-tab <?= $tabContact ? 'is-active' : '' ?>" href="<?= e(url('contact.php')) ?>">
            <span class="app-tab__ico"><?= icon('phone', 22) ?></span>
            <span class="app-tab__label">Contact</span>
        </a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js" defer></script>
    <script src="<?= e(asset('js/main.js')) ?>?v=menu44" defer></script>
</body>
</html>
