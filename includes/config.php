<?php
session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'badminton_event');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Global Application Settings
$stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settings_data = $stmt->fetchAll();
$settings = [];
foreach ($settings_data as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

// Ensure defaults
if (!isset($settings['max_participants'])) $settings['max_participants'] = 80;
if (!isset($settings['registration_open'])) $settings['registration_open'] = 1;
if (!isset($settings['event_date'])) $settings['event_date'] = '2026-07-25 16:00:00';

define('MAX_PARTICIPANTS', (int)$settings['max_participants']);
define('REGISTRATION_OPEN', (bool)$settings['registration_open']);
define('EVENT_DATE', '2026-07-25 16:00:00'); // Forced to this specific date

// Generate CSRF token if not exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
