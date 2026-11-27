<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo "Allow: /\n\n";
echo "Disallow: /config/\n";
echo "Disallow: /includes/\n\n";
echo 'Sitemap: ' . SITE_URL . "/sitemap.xml\n";
