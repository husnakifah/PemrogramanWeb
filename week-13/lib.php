<?php
session_start();
$db = new PDO('mysql:host=localhost;charset=utf8mb4;dbname=' . DB_NAME, 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function q(string $sql, array $p = []): PDOStatement { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES); }
function token(): string { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function csrf(): string { return '<input type="hidden" name="token" value="' . token() . '">'; }
function kirim(): bool {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;
    if (!hash_equals(token(), $_POST['token'] ?? '')) { http_response_code(403); exit('Permintaan ditolak.'); }
    return true;
}
function ke(string $u): void { header("Location: $u"); exit; }
function wajib(string ...$level): void {
    if (empty($_SESSION['user'])) ke('login.php');
    if (!q('SELECT 1 FROM users WHERE id=?', [$_SESSION['user']['id']])->fetch()) { $_SESSION = []; ke('login.php'); }
    if ($level && !in_array($_SESSION['user']['level'], $level, true)) { http_response_code(403); exit('Akses ditolak.'); }
}
function kepala(string $judul, array $menu = []): void {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . e($judul) . '</title><link rel="stylesheet" href="style.css"></head><body><nav>';
    foreach ($menu as $url => $teks) echo '<a href="' . $url . '">' . $teks . '</a>';
    echo '</nav><main><h1>' . e($judul) . '</h1>';
}
function kaki(): void { echo '</main></body></html>'; }
// tombol aksi yang mengubah data selalu lewat POST
function tombol(string $aksi, $id, string $teks, string $url = ''): string {
    return '<form class="mini" method="post" action="' . $url . '" onsubmit="return confirm(\'Lanjutkan?\')">' . csrf()
        . '<input type="hidden" name="aksi" value="' . $aksi . '"><input type="hidden" name="id" value="' . (int) $id . '"><button>' . $teks . '</button></form>';
}
