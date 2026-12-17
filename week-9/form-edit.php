<?php
require 'config.php';
require 'partials.php';
wajib_admin();
$s = cari_siswa($_GET['id'] ?? 0);
kepala('Ubah Data');
form_siswa('proses-edit.php', $s);
kaki();
