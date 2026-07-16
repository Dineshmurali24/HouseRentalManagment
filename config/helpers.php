<?php
require_once __DIR__ . '/database.php';

const APP_NAME = 'SmartRent';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    static $user = null;

    if ($user !== null) {
        return $user;
    }

    $statement = db()->prepare('SELECT id, name, email, role, phone, created_at FROM users WHERE id = ?');
    $statement->execute([$_SESSION['user_id']]);
    $user = $statement->fetch() ?: null;

    return $user;
}

function require_login(): array
{
    $user = current_user();

    if (!$user) {
        set_flash('Please login to continue.', 'warning');
        redirect('login.php');
    }

    return $user;
}

function require_role(array $roles): array
{
    $user = require_login();

    if (!in_array($user['role'], $roles, true)) {
        set_flash('You do not have permission to access that page.', 'danger');
        redirect('dashboard.php');
    }

    return $user;
}

function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type,
    ];
}

function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function verify_demo_password(string $plainPassword, string $storedPassword): bool
{
    if (strpos($storedPassword, 'sha256$') === 0) {
        return hash_equals(substr($storedPassword, 7), hash('sha256', $plainPassword));
    }

    return password_verify($plainPassword, $storedPassword);
}

function money($amount): string
{
    return 'Rs. ' . number_format((float) $amount, 0);
}

function property_image(?string $imageUrl): string
{
    $imageUrl = trim((string) $imageUrl);

    if ($imageUrl !== '') {
        return $imageUrl;
    }

    return 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=900&q=80';
}

function saved_property_ids(int $userId): array
{
    $statement = db()->prepare('SELECT property_id FROM saved_properties WHERE user_id = ?');
    $statement->execute([$userId]);

    return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}

function is_saved_property(int $userId, int $propertyId): bool
{
    $statement = db()->prepare('SELECT id FROM saved_properties WHERE user_id = ? AND property_id = ? LIMIT 1');
    $statement->execute([$userId, $propertyId]);

    return (bool) $statement->fetchColumn();
}

function safe_next_url(?string $url, string $fallback = 'properties.php'): string
{
    $url = trim((string) $url);

    if ($url === '' || preg_match('/^https?:\/\//i', $url) || str_starts_with($url, '//')) {
        return $fallback;
    }

    return $url;
}

function badge_class(string $status): string
{
    $map = [
        'active' => 'success',
        'booked' => 'info',
        'unavailable' => 'muted',
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        'cancelled' => 'muted',
    ];

    return $map[$status] ?? 'muted';
}