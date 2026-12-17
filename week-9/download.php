<?php
require 'config.php';
require 'partials.php';
wajib_admin();
$s = cari_siswa($_GET['id'] ?? 0);
$path = DIR_UPLOAD . basename($s['berkas'] ?? '');
if (!is_file($path)) { http_response_code(404); exit('Berkas tidak ada.'); }
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="berkas-' . $s['id'] . '.' . pathinfo($path, PATHINFO_EXTENSION) . '"');
readfile($path);
