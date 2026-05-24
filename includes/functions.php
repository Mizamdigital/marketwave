<?php
// step 5: helper functions to avoid repeating code everywhere


declare(strict_types=1);
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('location:' . APP_URL . '/' . ltrim($path, '/'));
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function money(float $amount): string
{
    return '₦' . number_format($amount, 2);
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!current_user()) {
        redirect('auth/login.php');
    }
}

function require_role(string $role): void
{
    require_login();
    if (current_user()['role'] !== $role) {
        flash('error', 'Unauthorized access.');
        redirect(role_dashboard(current_user()['role']));
    }
}

function role_dashboard(string $role): string
{
    if ($role === 'admin') {
        return 'admin/dashboard.php';
    }
    if ($role === 'vendor') {
        return 'vendor/dashboard.php';
    }
    return 'customer/dashboard.php';
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    if (!empty($_SESSION['flash'][$key])) {
        $message = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $message;
    }
    return null;
}

function app_setting(PDO $pdo, string $key, string $default = ''): string
{
    $stmt = $pdo->prepare('SELECT setting_value FROM app_settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : $default;
}

function developer_permission_required(PDO $pdo): void
{
    $enabled = app_setting($pdo, 'developer_access_enabled', '0');

    if ($enabled !== '1') {
        http_response_code(403);
        die('Developer backend access is disabled.');
    }

    $token = $_SERVER['HTTP_X_DEVELOPER_TOKEN'] ?? ($_GET['dev_token'] ?? '');

    if (!hash_equals(DEVELOPER_TOKEN, (string)$token)) {
        http_response_code(403);
        die('Developer permission denied.');
    }
}
