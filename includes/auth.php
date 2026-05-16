<?php

declare(strict_types=1);

namespace App\Includes;

/**
 * Initializes a secure runtime session and enforces strict browser cache boundaries.
 */
function require_secure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // Hardening session cookie parameters
        ini_set('session.cookie_httponly', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.cookie_samesite', 'Lax');
        session_start();

        // Prevent browser bfcache from exposing stale sensitive snapshots on back-navigation
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Cache-Control: post-check=0, pre-check=0", false);
        header("Pragma: no-cache");
    }
}

/**
 * Enforces Role-Based Access Control (RBAC).
 * * @param string $requiredRole The role required to access the resource ('admin' or 'client')
 */
function require_role(string $requiredRole): void
{
    require_secure_session();

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $requiredRole) {
        header("Location: /login.php");
        exit();
    }
}

/**
 * Generates or retrieves a cryptographically secure CSRF token.
 */
function get_csrf_token(): string
{
    require_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validates the transmitted CSRF token against the session state.
 */
function verify_csrf_token(?string $token): bool
{
    require_secure_session();
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$token);
}