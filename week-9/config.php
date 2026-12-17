<?php
session_start();
const DIR_UPLOAD = __DIR__ . '/uploads/';
const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

$db = new PDO('mysql:host=localhost;dbname=db_psb;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

function q(string $sql, array $p = []): PDOStatement { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES); }
function admin(): bool { return !empty($_SESSION['admin']); }
function wajib_admin(): void { if (!admin()) { header('Location: login.php'); exit; } }
function token(): string { return $_SESSION['token'] ??= bin2hex(random_bytes(16)); }
function cek_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(token(), $_POST['token'] ?? '')) { http_response_code(403); exit('Permintaan ditolak.'); }
}
function cari_siswa($id): array {
    $s = q('SELECT * FROM siswa WHERE id = ?', [(int) $id])->fetch();
    if (!$s) { http_response_code(404); exit('Data tidak ditemukan.'); }
    return $s;
}
// kembalikan data bersih dari form, atau hentikan dengan pesan galat
function data_form(): array {
    $d = [];
    foreach (['nama', 'alamat', 'jk', 'agama', 'sekolah'] as $k) $d[$k] = trim($_POST[$k] ?? '');
    if (in_array('', $d, true) || !in_array($d['jk'], ['L', 'P'], true) || !in_array($d['agama'], AGAMA, true)) exit('Semua kolom wajib diisi dengan benar.');
    return array_values($d);
}
// simpan berkas (PDF/JPG/PNG, maks 2 MB) dengan nama acak
function unggah(): ?string {
    $f = $_FILES['berkas'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    $tipe = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
    $ext = $f['error'] === UPLOAD_ERR_OK ? ($tipe[mime_content_type($f['tmp_name'])] ?? null) : null;
    if (!$ext || $f['size'] > 2 * 1024 * 1024) exit('Berkas harus PDF/JPG/PNG, maksimal 2 MB.');
    $nama = bin2hex(random_bytes(12)) . ".$ext";
    if (!move_uploaded_file($f['tmp_name'], DIR_UPLOAD . $nama)) exit('Gagal menyimpan berkas.');
    return $nama;
}
