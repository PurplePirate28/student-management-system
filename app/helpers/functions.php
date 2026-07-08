<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function asset(string $path): string
{
    return BASE_URL . '/public/' . ltrim($path, '/');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid security token.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function user_role(): ?string
{
    return $_SESSION['user']['role'] ?? null;
}

function is_admin(): bool
{
    return user_role() === 'administrator';
}

function is_teacher(): bool
{
    return user_role() === 'teacher';
}

function request_string(string $key, int $max = 255): string
{
    $value = trim((string) ($_POST[$key] ?? ''));
    return mb_substr($value, 0, $max);
}

function request_int(string $key): ?int
{
    $value = $_POST[$key] ?? $_GET[$key] ?? null;
    return filter_var($value, FILTER_VALIDATE_INT) !== false ? (int) $value : null;
}

function selected($actual, $expected): string
{
    return (string) $actual === (string) $expected ? 'selected' : '';
}

function checked($actual, $expected): string
{
    return (string) $actual === (string) $expected ? 'checked' : '';
}

function grade_letter(float $score): string
{
    return match (true) {
        $score >= 70 => 'A',
        $score >= 60 => 'B',
        $score >= 50 => 'C',
        $score >= 45 => 'D',
        $score >= 40 => 'E',
        default => 'F',
    };
}

function generate_student_code(int $sequence, int $year): string
{
    return 'SCH-' . $year . '-' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
}

function upload_photo(string $field, string $prefix): ?string
{
    if (empty($_FILES[$field]['name'])) {
        return null;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK || $_FILES[$field]['size'] > MAX_UPLOAD_BYTES) {
        throw new RuntimeException('Photo upload failed or exceeded 2MB.');
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($_FILES[$field]['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG, and WEBP photos are allowed.');
    }
    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0775, true);
    }
    $name = $prefix . '-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    move_uploaded_file($_FILES[$field]['tmp_name'], UPLOAD_PATH . '/' . $name);
    return $name;
}

