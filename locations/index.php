<?php
/**
 * /locations → main locations index
 */
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
header('Location: ' . location_url(), true, 301);
exit;
