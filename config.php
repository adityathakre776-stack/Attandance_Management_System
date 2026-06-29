<?php
// ============================================================
//  config.php — Global Configuration
//  Include this file at the top of every PHP page/API
// ============================================================

// ── Database Credentials ──────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');            // Change if you set a MySQL password
define('DB_NAME', 'attendance_db');

// ── Base URL (auto-detected) ──────────────────────────────
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL',   $protocol . '://' . $host . '/AAttendance');
define('PHOTOS_URL', BASE_URL . '/photos/');
define('PHOTOS_DIR', __DIR__ . '/photos/');

// ── Timezone ──────────────────────────────────────────────
date_default_timezone_set('Asia/Kolkata');

// ── Database Connection (MySQLi) ──────────────────────────
function getDB(): mysqli {
    static $db = null;
    if ($db === null) {
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($db->connect_error) {
            http_response_code(500);
            die(json_encode([
                'success' => false,
                'message' => 'Database connection failed: ' . $db->connect_error
            ]));
        }
        $db->set_charset('utf8mb4');
    }
    return $db;
}

// ── CORS + JSON Headers (for API files) ───────────────────
function setApiHeaders(): void {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// ── Helper: Send JSON response ────────────────────────────
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// ── Helper: Sanitize input ────────────────────────────────
function sanitize(string $value): string {
    return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
}
