<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly'=>true, 'secure'=>$secure, 'samesite'=>'Lax']);
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function money(float|int|string $amount): string { return CURRENCY_SYMBOL . number_format((float)$amount, 2); }
function redirect(string $path): never { header('Location: ' . APP_URL . '/' . ltrim($path, '/')); exit; }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid or expired form token. Please go back and retry.');
    }
}
verify_csrf();
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }
function require_login(): void { if (!current_user()) redirect('login.php'); }
function require_admin(): void { if (!is_admin()) redirect('admin/login.php'); }
function cart_count(): int { return array_sum(array_map('intval', $_SESSION['cart'] ?? [])); }
function product_image(?string $image): string {
    return $image ? APP_URL . '/uploads/products/' . rawurlencode($image) : APP_URL . '/assets/img/product-placeholder.svg';
}
function setting(string $key, string $fallback=''): string {
    static $settings = null;
    if ($settings === null) {
        try { $settings = db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR); }
        catch (Throwable) { $settings = []; }
    }
    return (string)($settings[$key] ?? $fallback);
}
