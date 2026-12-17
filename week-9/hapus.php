<?php
require 'config.php';
require 'partials.php';
wajib_admin(); cek_post();
$s = cari_siswa($_POST['id'] ?? 0);
q('DELETE FROM siswa WHERE id = ?', [$s['id']]);
if ($s['berkas']) @unlink(DIR_UPLOAD . $s['berkas']);
header('Location: list-siswa.php');
