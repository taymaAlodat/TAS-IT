<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function appBaseUrl(): string {
    $script = str_replace('\\\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $parts = explode('/', trim($script, '/'));
    // The project folder is the first path segment under the web server root.
    return isset($parts[0]) && $parts[0] !== '' ? '/' . $parts[0] : '';
}

function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . appBaseUrl() . '/index.php');
        exit;
    }
}

function requireRole(string $role): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('403 - You are not allowed to access this page.');
    }
}

function redirectByRole(string $role): void {
    $base = appBaseUrl();
    $destinations = [
        'student' => '/homepage.php',
        'instructor' => '/homepage.php',
        'admin' => '/homepage.php'
    ];
    if (!isset($destinations[$role])) {
        header('Location: ' . $base . '/index.php');
        exit;
    }
    header('Location: ' . $base . $destinations[$role]);
    exit;
}
