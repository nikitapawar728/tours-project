<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tours');

// Site Configuration
define('SITE_NAME', 'TravelBooking Pro');
define('SITE_URL', 'http://localhost/tours%20project');
define('ADMIN_EMAIL', 'admin@travelbooking.com');

// Razorpay Configuration (Add your keys)
define('RAZORPAY_KEY_ID', 'your_razorpay_key_id');
define('RAZORPAY_KEY_SECRET', 'your_razorpay_key_secret');

// WhatsApp Configuration
define('WHATSAPP_NUMBER', '+919876543210');

// Upload Directories
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('PACKAGE_UPLOAD_DIR', UPLOAD_DIR . 'packages/');
define('USER_UPLOAD_DIR', UPLOAD_DIR . 'users/');

// Create upload directories if they don't exist
if (!file_exists(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
if (!file_exists(PACKAGE_UPLOAD_DIR)) mkdir(PACKAGE_UPLOAD_DIR, 0777, true);
if (!file_exists(USER_UPLOAD_DIR)) mkdir(USER_UPLOAD_DIR, 0777, true);

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
