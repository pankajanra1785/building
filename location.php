<?php
/**
 * Dynamic location page – /locations/{slug} or /location.php?slug=
 */
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/enquiry-handler.php';
require_once __DIR__ . '/includes/location-page-template.php';

$slug = isset($_GET['slug']) ? strtolower(trim((string) $_GET['slug'])) : '';
$slug = preg_replace('/[^a-z0-9\-]/', '', $slug) ?? '';

if ($slug === '' || !get_location($slug)) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

render_location_page($slug);
