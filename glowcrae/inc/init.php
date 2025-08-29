<?php
// Basic app bootstrap
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Simple auth helpers
function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function require_login(): void {
    if (!is_logged_in()) {
        $bp = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
        if ($bp === '' || $bp === '.') {
            $bp = '';
        }
        header('Location: ' . $bp . '/login.php');
        exit;
    }
}

function login(string $email, int $userId = null): void {
    $_SESSION['user'] = [
        'id' => $userId,
        'email' => $email,
        'name' => explode('@', $email)[0]
    ];
}

function logout(): void {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

// Base path helper
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
if ($basePath === '' || $basePath === '.') {
    $basePath = '';
}
?>
