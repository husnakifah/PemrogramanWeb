<?php
require 'config.php';
$s = q('SELECT * FROM calon_siswa WHERE id = ?', [(int) ($_GET['id'] ?? 0)])->fetch() ?: ke('list-siswa.php');
kepala('Ubah Data', MENU); form_siswa('proses-edit.php', $s); kaki();
