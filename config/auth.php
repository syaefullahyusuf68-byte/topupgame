<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Deteksi otomatis lokasi folder aplikasi di dalam document root hosting.
if (!defined('NEXORA_BASE_URL')) {
    $appRoot = realpath(__DIR__ . '/..');
    $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $base = '';
    if ($appRoot && $docRoot && strpos($appRoot, $docRoot) === 0) {
        $base = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
    }
    define('NEXORA_BASE_URL', rtrim($base, '/'));
}
function nexora_url(string $path = ''): string {
    return NEXORA_BASE_URL . '/' . ltrim($path, '/');
}
function is_logged_in(): bool { return isset($_SESSION['user']) && is_array($_SESSION['user']); }
function current_role(): string { return $_SESSION['user']['role'] ?? 'guest'; }
function require_login(): void {
    if (!is_logged_in()) { header('Location: ' . nexora_url('login.php')); exit; }
}
function require_admin(): void {
    require_login();
    if (current_role() !== 'admin') {
        http_response_code(403);
        echo '<!doctype html><html lang="id"><meta charset="utf-8"><title>Akses ditolak</title><body style="font-family:Arial;background:#090b13;color:white;padding:50px"><h1>403 — Akses ditolak</h1><p>Halaman ini khusus administrator.</p><a style="color:#9a75ff" href="' . htmlspecialchars(nexora_url('dashboard.php'), ENT_QUOTES, 'UTF-8') . '">Kembali ke dashboard</a></body></html>';
        exit;
    }
}
function require_user(): void {
    require_login();
    if (current_role() !== 'user') { header('Location: ' . nexora_url('admin/index.php')); exit; }
}
function redirect_by_role(): void {
    if (!is_logged_in()) { header('Location: ' . nexora_url('login.php')); }
    elseif (current_role() === 'admin') { header('Location: ' . nexora_url('admin/index.php')); }
    else { header('Location: ' . nexora_url('dashboard.php')); }
    exit;
}
