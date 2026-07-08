<?php
declare(strict_types=1);

final class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (!current_user()) {
            redirect('login.php');
        }

        if (($_SESSION['last_activity'] ?? 0) + SESSION_TIMEOUT_SECONDS < time()) {
            session_destroy();
            session_start();
            flash('error', 'Your session expired. Please sign in again.');
            redirect('login.php');
        }
        $_SESSION['last_activity'] = time();
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();
        if (!in_array(user_role(), $roles, true)) {
            http_response_code(403);
            exit('Access denied.');
        }
    }
}

