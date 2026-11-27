<?php
/**
 * SEO meta tags, Open Graph, Twitter Cards, JSON-LD helpers
 */
declare(strict_types=1);

function render_seo(array $seo = []): void
{
    $title = $seo['title'] ?? SITE_NAME . ' | Building Construction Company in Badangpet Hyderabad';
    $description = $seo['description'] ?? 'Mokshitha Associates delivers building construction, house construction, architectural design, structural engineering and estimation services for residential, commercial, educational and industrial projects in Hyderabad.';
    $canonical = $seo['canonical'] ?? SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/');
    // Clean query strings from canonical where not needed
    $canonical = strtok($canonical, '?') ?: $canonical;
    $ogImage = $seo['og_image'] ?? asset('images/og-default.jpg');
    $ogType = $seo['og_type'] ?? 'website';
    $robots = $seo['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $keywords = $seo['keywords'] ?? '';
    ?>
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <?php if ($keywords !== ''): ?>
    <meta name="keywords" content="<?= e($keywords) ?>">
    <?php endif; ?>
    <meta name="robots" content="<?= e($robots) ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta name="author" content="<?= e(SITE_NAME) ?>">
    <meta name="theme-color" content="#0B1F3A">

    <!-- Open Graph -->
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <?php
}

function organization_schema(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => ['Organization', 'ProfessionalService'],
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'logo' => asset('images/logo.png'),
        'email' => SITE_EMAIL,
        'telephone' => SITE_PHONE,
        'sameAs' => [SITE_WHATSAPP_URL],
        'description' => 'Building construction company in Badangpet, Hyderabad offering house construction, residential building construction, architectural design, structural engineering and estimation services.',
        'areaServed' => 'IN',
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Plot No. 89, Nivasainica Associates, Almasinda, Badangpet',
            'addressLocality' => 'Hyderabad',
            'addressRegion' => 'Telangana',
            'postalCode' => '500058',
            'addressCountry' => 'IN',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => SITE_PHONE,
            'contactType' => 'customer service',
            'email' => SITE_EMAIL,
            'availableLanguage' => ['English', 'Hindi', 'Telugu'],
        ],
    ];
}

function website_schema(): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => SITE_URL . '/services.php?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
}

function breadcrumb_schema(array $items): array
{
    $list = [];
    $pos = 1;
    foreach ($items as $item) {
        $list[] = [
            '@type' => 'ListItem',
            'position' => $pos++,
            'name' => $item['name'],
            'item' => $item['url'],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $list,
    ];
}

function service_schema(array $service, string $pageUrl): array
{
    return [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service['title'],
        'description' => $service['short'],
        'provider' => [
            '@type' => 'Organization',
            'name' => SITE_NAME,
            'telephone' => SITE_PHONE,
            'email' => SITE_EMAIL,
        ],
        'url' => $pageUrl,
        'areaServed' => 'IN',
    ];
}

function faq_schema(array $faqs): array
{
    $entities = [];
    foreach ($faqs as $faq) {
        $entities[] = [
            '@type' => 'Question',
            'name' => $faq['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['a'],
            ],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $entities,
    ];
}

function render_json_ld(array ...$schemas): void
{
    foreach ($schemas as $schema) {
        if (empty($schema)) {
            continue;
        }
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}
