<?php
require 'config.php';
require 'partials.php';
wajib_admin(); cek_post();
$lama = cari_siswa($_POST['id'] ?? 0);
$d = data_form();
$baru = unggah();
$d[] = $baru ?? $lama['berkas'];
$d[] = $lama['id'];
q('UPDATE siswa SET nama=?, alamat=?, jk=?, agama=?, sekolah=?, berkas=? WHERE id=?', $d);
if ($baru && $lama['berkas']) @unlink(DIR_UPLOAD . $lama['berkas']);
header('Location: list-siswa.php');
