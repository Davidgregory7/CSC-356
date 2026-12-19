<?php
// Start the session before sending HTML. Prevent cached dashboard pages
// from displaying stale crew information after sign-out.
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();
header('Cache-Control: no-store');
require_once __DIR__ . '/database.php';

function redirectTo(string $page): never {
    header("Location: $page", true, 303);
    exit;
}
function safe(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
// Require a matching session token for sign-in and sign-out requests.
$_SESSION['token'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token']))) {
    http_response_code(403);
    exit('This form has expired. Reload the page and try again.');
}
