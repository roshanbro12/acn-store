<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/database.php';

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money(mixed $v): string { return 'Rs. ' . number_format((float)$v, 0); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid request token. Please go back and try again.');
    }
}
function setting(string $key, string $fallback=''): string {
    try { $q=db()->prepare('SELECT setting_value FROM settings WHERE setting_key=?'); $q->execute([$key]); return (string)($q->fetchColumn() ?: $fallback); }
    catch (Throwable $e) { return $fallback; }
}
function admin_required(): void {
    if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
}
function admin_log(string $action, string $details=''): void {
    if (empty($_SESSION['admin_id'])) return;
    try { $q=db()->prepare('INSERT INTO audit_logs(admin_id, action, details, ip_address) VALUES(?,?,?,?)'); $q->execute([$_SESSION['admin_id'],$action,$details,$_SERVER['REMOTE_ADDR'] ?? '']); } catch(Throwable $e) {}
}
