<?php
session_start();
require_once 'db.php';
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'museumdb');

// File upload paths
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('MODEL_PATH', UPLOAD_PATH . 'models/');
define('MARKER_PATH', UPLOAD_PATH . 'markers/');
define('VIDEO_PATH', UPLOAD_PATH . 'videos/');
define('SOUND_PATH', UPLOAD_PATH . 'sounds/');
define('QRCODE_PATH', __DIR__ . '/qrcodes/');

// Create database connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) throw new Exception("Database connection failed");
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("System maintenance in progress.");
}

// Create upload directories
$directories = [UPLOAD_PATH, MODEL_PATH, MARKER_PATH, VIDEO_PATH, SOUND_PATH, QRCODE_PATH];
foreach ($directories as $dir) {
    if (!file_exists($dir)) mkdir($dir, 0755, true);
}
?>