<?php
declare(strict_types=1);

final class AuthController extends BaseController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $user = (new User())->authenticate(request_string('email'), (string) ($_POST['password'] ?? ''));
            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                $_SESSION['last_activity'] = time();
                redirect('index.php');
            }
            flash('error', 'Invalid credentials or locked account.');
        }
        require __DIR__ . '/../../views/auth/login.php';
    }

    public function logout(): void
    {
        if (current_user()) {
            (new AuditLog())->record('logout', (int) current_user()['id'], 'users', (int) current_user()['id']);
        }
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('success', 'You have signed out.');
        redirect('login.php');
    }

    public function changePassword(): void
    {
        AuthMiddleware::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $new = (string) ($_POST['new_password'] ?? '');
            if (strlen($new) < 8) {
                flash('error', 'New password must be at least 8 characters.');
            } elseif ((new User())->changePassword((int) current_user()['id'], (string) ($_POST['current_password'] ?? ''), $new)) {
                flash('success', 'Password changed successfully.');
            } else {
                flash('error', 'Current password is incorrect.');
            }
        }
        $this->render('auth/change_password', ['title' => 'Change Password']);
    }

    public function forgotPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            flash('success', 'If that email exists, a school administrator can issue a reset token.');
        }
        require __DIR__ . '/../../views/auth/forgot_password.php';
    }
}

