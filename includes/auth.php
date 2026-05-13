<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['utente_id']);
}

function isAdmin(): bool {
    return isset($_SESSION['ruolo']) && $_SESSION['ruolo'] === 'admin';
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/fitflow_altervista/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function requireAdmin(): void {
    if (!isAdmin()) {
        http_response_code(403);
        die('Accesso negato.');
    }
}

function logout(): void {
    $_SESSION = [];
    session_destroy();
}

/**
 * Sanitize & validate generic input
 */
function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}
