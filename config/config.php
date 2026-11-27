<?php
/**
 * Mokshitha Associates – Site Configuration
 */
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'Mokshitha Associates');
define('SITE_TAGLINE', 'Design | Plan | Construct');
define('SITE_PHONE', '+91 99086 78243');
define('SITE_PHONE_TEL', '+919908678243');
define('SITE_WHATSAPP', '919908678243');
define('SITE_EMAIL', 'mokshithaassociates7@gmail.com');
define('SITE_WHATSAPP_URL', 'https://wa.me/919908678243');
define('SITE_ADDRESS', 'Plot No. 89, Nivasainica Associates, Almasinda, Badangpet, Hyderabad, Telangana – 500058');
define('SITE_ADDRESS_MAP', 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Plot No. 89, Nivasainica Associates, Almasinda, Badangpet, Hyderabad, Telangana 500058'));

// Detect base URL dynamically for local (/bulding) and live domain root (/)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Prefer filesystem path vs document root (reliable with URL rewrites)
$basePath = '';
$docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
$appRoot = realpath(__DIR__ . '/..');
if ($docRoot && $appRoot) {
    $docRootNorm = str_replace('\\', '/', $docRoot);
    $appRootNorm = str_replace('\\', '/', $appRoot);
    if (str_starts_with($appRootNorm, $docRootNorm)) {
        $basePath = substr($appRootNorm, strlen($docRootNorm));
    }
}
if ($basePath === '' || $basePath === false) {
    // Fallback: SCRIPT_NAME directory (ignore /locations rewrite segments)
    $scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = rtrim(dirname($scriptName), '/');
    if (basename($basePath) === 'locations' || basename($basePath) === 'pages') {
        $basePath = dirname($basePath);
    }
}
$basePath = str_replace('\\', '/', (string) $basePath);
$basePath = rtrim($basePath, '/');
if ($basePath === '/' || $basePath === '.' || $basePath === '') {
    $basePath = '';
}
define('BASE_PATH', $basePath);
define('SITE_URL', $protocol . '://' . $host . BASE_PATH);
define('ASSETS_URL', SITE_URL . '/assets');

date_default_timezone_set('Asia/Kolkata');

/**
 * Services catalogue – single source of truth
 */
function get_services(): array
{
    return [
        'buildings' => [
            'slug' => 'buildings',
            'title' => 'Buildings',
            'short' => 'End-to-end building design and development for residential, commercial and institutional projects.',
            'icon' => 'building-2',
            'image' => 'services/buildings.jpg',
            'meta_title' => 'Building Design & Construction Services | Mokshitha Associates',
            'meta_desc' => 'Professional building design and construction consultancy for residential, commercial, educational and industrial projects by Mokshitha Associates.',
        ],
        'structural-engineering' => [
            'slug' => 'structural-engineering',
            'title' => 'Structural Engineering',
            'short' => 'Reliable structural analysis and design ensuring safety, durability and code compliance.',
            'icon' => 'hard-hat',
            'image' => 'services/structural.jpg',
            'meta_title' => 'Structural Engineering Consultants | Mokshitha Associates',
            'meta_desc' => 'Expert structural engineering services including analysis, design and IS code compliance for safe, efficient structures.',
        ],
        'architectural-designs' => [
            'slug' => 'architectural-designs',
            'title' => 'Architectural Designs',
            'short' => 'Thoughtful architectural concepts that balance aesthetics, function and buildability.',
            'icon' => 'pen-tool',
            'image' => 'services/architectural.jpg',
            'meta_title' => 'Architectural Design Services | Mokshitha Associates',
            'meta_desc' => 'Premium architectural design services for homes, offices, schools and industrial facilities with practical, elegant solutions.',
        ],
        'planning-permissions' => [
            'slug' => 'planning-permissions',
            'title' => 'Planning & Permissions',
            'short' => 'Complete support for building plan approvals and statutory permissions.',
            'icon' => 'file-check',
            'image' => 'services/planning.jpg',
            'meta_title' => 'Building Planning and Permissions | Mokshitha Associates',
            'meta_desc' => 'Assistance with building plan approvals, planning permissions and statutory clearances for smooth project commencement.',
        ],
        'estimation-boq' => [
            'slug' => 'estimation-boq',
            'title' => 'Estimations & BOQ',
            'short' => 'Accurate cost estimates and detailed bills of quantities for informed decisions.',
            'icon' => 'calculator',
            'image' => 'services/estimation.jpg',
            'meta_title' => 'Estimation and BOQ Services | Mokshitha Associates',
            'meta_desc' => 'Detailed construction cost estimation and BOQ preparation for transparent budgeting and tendering.',
        ],
        'construction' => [
            'slug' => 'construction',
            'title' => 'Construction',
            'short' => 'Quality-focused construction execution with disciplined site management.',
            'icon' => 'crane',
            'image' => 'services/construction.jpg',
            'meta_title' => 'Building Construction Services | Mokshitha Associates',
            'meta_desc' => 'Professional construction services delivering quality workmanship, safety and timely project completion.',
        ],
        'land-survey' => [
            'slug' => 'land-survey',
            'title' => 'Land Survey Work',
            'short' => 'Precise land surveying for boundaries, topography and development planning.',
            'icon' => 'map',
            'image' => 'services/survey.jpg',
            'meta_title' => 'Land Survey Services | Mokshitha Associates',
            'meta_desc' => 'Accurate land survey work for property boundaries, topography and layout planning by Mokshitha Associates.',
        ],
        'layout-designing' => [
            'slug' => 'layout-designing',
            'title' => 'Layout Designing',
            'short' => 'Efficient site and plot layouts that maximise usability and value.',
            'icon' => 'layout',
            'image' => 'services/layout.jpg',
            'meta_title' => 'Layout Designing Services | Mokshitha Associates',
            'meta_desc' => 'Professional layout designing for plots, residential colonies and commercial developments.',
        ],
        'property-valuation' => [
            'slug' => 'property-valuation',
            'title' => 'Property Valuation',
            'short' => 'Independent property valuation for finance, sale, purchase and legal needs.',
            'icon' => 'landmark',
            'image' => 'services/valuation.jpg',
            'meta_title' => 'Property Valuation Services | Mokshitha Associates',
            'meta_desc' => 'Credible property valuation services for residential and commercial assets based on market and technical assessment.',
        ],
        'rcc-steel-design' => [
            'slug' => 'rcc-steel-design',
            'title' => 'RCC & Steel Structure Design',
            'short' => 'Specialised RCC and steel structure design for strength and economy.',
            'icon' => 'columns',
            'image' => 'services/rcc-steel.jpg',
            'meta_title' => 'RCC & Steel Structure Design | Mokshitha Associates',
            'meta_desc' => 'Expert RCC structural design and steel structure design services compliant with IS codes and project requirements.',
        ],
        'rcc-structure' => [
            'slug' => 'rcc-structure',
            'title' => 'RCC Structure',
            'short' => 'Complete RCC frame design—slabs, beams, columns and foundations to IS codes.',
            'icon' => 'columns',
            'image' => 'services/rcc-structure.jpg',
            'meta_title' => 'RCC Structure Design | Mokshitha Associates',
            'meta_desc' => 'Professional RCC structure design for residential, commercial and institutional buildings with IS code compliance and buildable detailing.',
        ],
        'steel-structures' => [
            'slug' => 'steel-structures',
            'title' => 'Steel Structures',
            'short' => 'Steel building, shed and frame design for speed, span and fabrication clarity.',
            'icon' => 'crane',
            'image' => 'services/steel-structures.jpg',
            'meta_title' => 'Steel Structure Design | Mokshitha Associates',
            'meta_desc' => 'Expert steel structure design for industrial sheds, commercial halls, mezzanines and PEB systems with practical connection concepts.',
        ],
        'industrial-structures' => [
            'slug' => 'industrial-structures',
            'title' => 'Industrial Structures',
            'short' => 'Factories, warehouses and workshops designed for equipment loads and clear spans.',
            'icon' => 'factory',
            'image' => 'services/industrial-structures.jpg',
            'meta_title' => 'Industrial Structure Design | Mokshitha Associates',
            'meta_desc' => 'Industrial structure design for factories, warehouses, PEB sheds and workshops with equipment loads, crane beams and expansion planning.',
        ],
        'precast-pt-prestress' => [
            'slug' => 'precast-pt-prestress',
            'title' => 'Design of Precast, PT & Prestress',
            'short' => 'Precast, post-tensioned and prestressed concrete design for speed and long spans.',
            'icon' => 'layers',
            'image' => 'services/precast-pt-prestress.jpg',
            'meta_title' => 'Precast, PT & Prestressed Design | Mokshitha Associates',
            'meta_desc' => 'Design of precast concrete, post-tensioned (PT) slabs and prestressed members for buildings and infrastructure with Indian practice.',
        ],
        'sub-structures' => [
            'slug' => 'sub-structures',
            'title' => 'Design of Sub Structures',
            'short' => 'Foundations, pile caps, rafts and retaining systems matched to soil and loads.',
            'icon' => 'foundation',
            'image' => 'services/sub-structures.jpg',
            'meta_title' => 'Sub Structure Design | Foundations | Mokshitha Associates',
            'meta_desc' => 'Sub structure design including footings, rafts, pile foundations, pile caps and retaining walls based on geotechnical inputs.',
        ],
        'bridge-design' => [
            'slug' => 'bridge-design',
            'title' => 'Design of Bridges',
            'short' => 'Bridge and culvert structural design for roads, campuses and approach works.',
            'icon' => 'bridge',
            'image' => 'services/bridge-design.jpg',
            'meta_title' => 'Bridge Design Consultants | Mokshitha Associates',
            'meta_desc' => 'Design of bridges, culverts and approach structures with RCC and prestressed options suited to Indian site conditions.',
        ],
        'seismic-wind-analysis' => [
            'slug' => 'seismic-wind-analysis',
            'title' => 'Seismic & Wind Analysis',
            'short' => 'Advanced seismic and wind load analysis for safer, resilient buildings.',
            'icon' => 'wind',
            'image' => 'services/seismic.jpg',
            'meta_title' => 'Seismic Analysis & Wind Load Analysis | Mokshitha Associates',
            'meta_desc' => 'Professional seismic analysis and wind load analysis for buildings and structures using modern engineering tools.',
        ],
        'etabs-staad' => [
            'slug' => 'etabs-staad',
            'title' => 'ETABS, STAAD.Pro & IS Code Compliance',
            'short' => 'Computer-aided structural design with ETABS, STAAD.Pro and IS code checks.',
            'icon' => 'monitor',
            'image' => 'services/etabs.jpg',
            'meta_title' => 'ETABS & STAAD.Pro Structural Design | Mokshitha Associates',
            'meta_desc' => 'Structural design and analysis using ETABS, STAAD.Pro with full IS code compliance for reliable outcomes.',
        ],
        'building-testing-strengthening' => [
            'slug' => 'building-testing-strengthening',
            'title' => 'Building Testing & Structural Strengthening',
            'short' => 'Condition assessment, testing and strengthening for existing structures.',
            'icon' => 'shield-check',
            'image' => 'services/testing.jpg',
            'meta_title' => 'Building Testing & Structural Strengthening | Mokshitha Associates',
            'meta_desc' => 'Building testing and structural strengthening services to assess, repair and upgrade existing structures safely.',
        ],
        'project-types' => [
            'slug' => 'project-types',
            'title' => 'Residential, Commercial, Educational & Industrial',
            'short' => 'Tailored engineering solutions across residential, commercial, educational and industrial sectors.',
            'icon' => 'layers',
            'image' => 'services/sectors.jpg',
            'meta_title' => 'Residential Commercial Educational Industrial Projects | Mokshitha Associates',
            'meta_desc' => 'Engineering and construction consultancy for residential, commercial, educational and industrial developments.',
        ],
    ];
}

function get_service(string $slug): ?array
{
    $services = get_services();
    return $services[$slug] ?? null;
}

function e(?string $str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    return ASSETS_URL . '/' . ltrim($path, '/');
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return SITE_URL . ($path !== '' ? '/' . $path : '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function whatsapp_link(string $message = ''): string
{
    $base = SITE_WHATSAPP_URL;
    if ($message !== '') {
        return $base . '?text=' . rawurlencode($message);
    }
    return $base . '?text=' . rawurlencode('Hello Mokshitha Associates, I would like to enquire about your services.');
}

require_once __DIR__ . '/locations.php';
require_once __DIR__ . '/../includes/seo.php';
require_once __DIR__ . '/../includes/breadcrumbs.php';
