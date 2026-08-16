<?php
/**
 * Open-source feature configuration template.
 * Copy to includes/config.php and fill values via environment variables.
 */

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

define('DB_HOST', getenv('APP_DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('APP_DB_NAME') ?: 'app');
define('DB_USER', getenv('APP_DB_USER') ?: 'app');
define('DB_PASS', getenv('APP_DB_PASS') ?: '');
define('SITE_NAME', getenv('APP_NAME') ?: 'OpenSocial');
define('SITE_URL', rtrim(getenv('APP_URL') ?: 'https://example.com', '/'));

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(503);
    exit('Database unavailable.');
}

function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

function redirect(string $url): never {
    header("Location: " . $url);
    exit;
}

function sanitize($value): string {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

function mediaUrl($path, $type = 'avatar'): string {
    $path = trim((string)$path);
    if ($path === '') {
        return SITE_URL . '/assets/placeholder.png';
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    return SITE_URL . '/' . ltrim(str_replace('\\', '/', $path), '/');
}
