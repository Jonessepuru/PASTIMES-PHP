<?php
/*
 * Pastimes - Vintage Clothing Marketplace
 * Configuration file
 * Author: Student Project (WEDE6021)
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site settings
define('SITE_NAME', 'Pastimes');
define('SITE_TAGLINE', 'Where Yesterday Finds Tomorrow');
define('SITE_EMAIL', 'hello@pastimes.co.za');

// Detect base URL automatically
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$base = rtrim($script === '/' ? '' : $script, '/');
define('BASE_URL', $protocol . '://' . $host . $base);

// Data paths
define('DATA_DIR', __DIR__ . '/../data');
define('PRODUCTS_FILE', DATA_DIR . '/products.json');
define('USERS_FILE', DATA_DIR . '/users.json');
define('ORDERS_FILE', DATA_DIR . '/orders.json');

// Timezone
date_default_timezone_set('Africa/Johannesburg');

// Simple error reporting toggle for development
error_reporting(E_ALL);
ini_set('display_errors', '1');
