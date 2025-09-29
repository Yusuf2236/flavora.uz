<?php
/**
 * Production Configuration for Flavor.uz
 * Bu faylni serverga yuklaganda config.php nomiga o'zgartiring
 */

// Database Configuration for Production
define('DB_HOST', 'localhost'); // Server host (hosting xizmati beradi)
define('DB_NAME', 'flavor_uz'); // Server database nomi
define('DB_USER', 'your_username'); // Server username
define('DB_PASS', 'your_password'); // Server password

// Site Configuration
define('SITE_URL', 'https://flavor.uz');
define('SITE_NAME', 'Flavor.uz');
define('ADMIN_EMAIL', 'admin@flavor.uz');

// Security
define('ENCRYPTION_KEY', 'your_encryption_key_here'); // 32 ta belgi
define('JWT_SECRET', 'your_jwt_secret_here'); // 64 ta belgi

// Email Configuration (SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your_email@gmail.com');
define('SMTP_PASSWORD', 'your_app_password');
define('SMTP_FROM_EMAIL', 'noreply@flavor.uz');
define('SMTP_FROM_NAME', 'Flavor.uz');

// File Upload Settings
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Cache Settings
define('CACHE_ENABLED', true);
define('CACHE_DURATION', 3600); // 1 hour

// Debug Mode (Production da false bo'lishi kerak)
define('DEBUG_MODE', false);
define('SHOW_ERRORS', false);

// Timezone
date_default_timezone_set('Asia/Tashkent');

// Error Reporting (Production da o'chiriladi)
if (!DEBUG_MODE) {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/error.log');
}
?>
