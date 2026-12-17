<?php
require 'config.php';
require 'partials.php';
cek_post();
$d = data_form();
$d[] = unggah();
q('INSERT INTO siswa (nama, alamat, jk, agama, sekolah, berkas) VALUES (?,?,?,?,?,?)', $d);
$_SESSION['milik'] = (int) $db->lastInsertId();
header('Location: cetak.php?id=' . $_SESSION['milik']);
