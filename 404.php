<?php
declare(strict_types=1);
http_response_code(404);
require_once __DIR__ . '/config/config.php';

$currentPage = '404';
$seo = [
    'title' => 'Page Not Found | Mokshitha Associates',
    'description' => 'The page you requested could not be found on the Mokshitha Associates website.',
    'canonical' => url('404.php'),
    'robots' => 'noindex, follow',
];
$pageSchemas = [organization_schema()];
$bodyClass = 'error-body';

require __DIR__ . '/includes/header.php';
?>

<section class="error-page">
    <div>
        <h1>404</h1>
        <h2>Page not found</h2>
        <p>The page you are looking for may have been moved or no longer exists. Please return home or browse our services.</p>
        <a href="<?= e(url()) ?>/" class="btn btn--primary">Back to Home</a>
        <a href="<?= e(url('services.php')) ?>" class="btn btn--outline">View Services</a>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn--outline">Contact Us</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
