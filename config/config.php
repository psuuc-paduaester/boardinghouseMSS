<?php
/**
 * Configuration File
 * Boarding House Management System
 */

// Database Configuration
define('DB_HOST', getenv('BHMSS_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('BHMSS_DB_NAME') ?: 'bhmss');
define('DB_USER', getenv('BHMSS_DB_USER') ?: 'root');
define('DB_PASS', getenv('BHMSS_DB_PASS') ?: '');

// Application Configuration
define('APP_NAME', 'Boarding House Management System');
define('APP_ACRONYM', 'BHMSS');
define('APP_DESCRIPTION', 'Web-Based Platform for Pangasinan State University Asingan Campus Boarding House Management');

// Campus Location (Pangasinan State University Asingan Campus)
define('CAMPUS_NAME', 'Pangasinan State University Asingan Campus');
define('CAMPUS_LAT', '15.9870');
define('CAMPUS_LNG', '120.6700');
define('RADIUS_LIMIT', 2); // in kilometers

// System Settings
define('DEFAULT_RENTAL_SINGLE', 1500);
define('DEFAULT_RENTAL_DOUBLE', 2500);
define('DEFAULT_RENTAL_TRIPLE', 3500);
define('CURRENCY', 'PHP');
define('TIMEZONE', 'Asia/Manila');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// File Upload Settings
define('UPLOAD_MAX_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour
define('COOKIE_NAME', 'bhmss_session');
define('COOKIE_PATH', '/');
define('COOKIE_DOMAIN', '');
define('COOKIE_SECURE', false);
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Lax');

// Security - Strengthened
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8); // Increased from 6 to 8
define('MAX_LOGIN_ATTEMPTS', 3);
define('LOGIN_LOCKOUT_STEP_SECONDS', 10);
define('LOGIN_LOCKOUT_MAX_SECONDS', 50);
define('LOCKOUT_DURATION', 900); // 15 minutes

// Date & Time Format
define('DATE_FORMAT', 'Y-m-d');
define('TIME_FORMAT', 'H:i:s');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'F j, Y');
define('DISPLAY_DATETIME_FORMAT', 'F j, Y g:i A');

// Error Reporting (Set to 0 in production)
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

// Set timezone
date_default_timezone_set(TIMEZONE);

// Base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if (!preg_match('/\A[a-zA-Z0-9.\-\[\]:]+\z/', $host)) {
	$host = 'localhost';
}
$script = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');
$baseUrl = getenv('BHMSS_BASE_URL') ?: ($protocol . '://' . $host . $script);
define('BASE_URL', rtrim($baseUrl, '/'));
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOADS_URL', BASE_URL . '/uploads');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('STORAGE_PATH', ROOT_PATH . 'storage/');
define('PAYMENT_DOCUMENTS_PATH', STORAGE_PATH . 'payment_documents/');
define('BUSINESS_PERMITS_PATH', STORAGE_PATH . 'business_permits/');
define('CONFIG_PATH', ROOT_PATH . 'config/');
define('MODEL_PATH', ROOT_PATH . 'models/');
define('CONTROLLER_PATH', ROOT_PATH . 'controllers/');
define('VIEW_PATH', ROOT_PATH . 'views/');
define('ASSETS_PATH', ROOT_PATH . 'assets/');
define('INCLUDE_PATH', ROOT_PATH . 'includes/');

// Maintenance Mode
define('MAINTENANCE_MODE', false);

// Version
define('APP_VERSION', '1.0.0');
define('BUILD_DATE', '2026-01-15');

