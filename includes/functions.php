<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        flash('error', 'Please log in to access the admin dashboard.');
        redirect('/admin/login.php');
    }
}

function old(string $key, string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

function clear_old_input(): void
{
    unset($_SESSION['old']);
}

function booking_reference(int $id): string
{
    return 'BK-' . date('Y') . '-' . str_pad((string)$id, 4, '0', STR_PAD_LEFT);
}

function sort_link(string $label, string $column, string $currentSort, string $currentDirection): string
{
    $nextDirection = ($currentSort === $column && $currentDirection === 'asc') ? 'desc' : 'asc';
    $params = $_GET;
    $params['sort'] = $column;
    $params['direction'] = $nextDirection;
    $params['page'] = 1;
    $arrow = $currentSort === $column ? ($currentDirection === 'asc' ? ' ↑' : ' ↓') : '';
    return '<a href="?' . e(http_build_query($params)) . '">' . e($label . $arrow) . '</a>';
}


function booking_id_from_reference(string $reference): int
{
    if (preg_match('/BK-\d{4}-(\d+)/i', trim($reference), $matches)) {
        return (int)$matches[1];
    }
    return 0;
}

function allowed_locations(): array
{
    return ['Main room', 'Window table', 'Terrace', 'Private room'];
}

function allowed_times(): array
{
    return ['17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30'];
}
