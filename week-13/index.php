<?php
require 'config.php';
wajib(); kepala('Beranda', menu());
$pesan = ['admin' => 'Anda dapat mengelola seluruh akun.', 'guru' => 'Area guru: jadwal mengajar dan penilaian.', 'siswa' => 'Area siswa: jadwal pelajaran dan nilai.'];
$u = $_SESSION['user'];
echo '<div class="kartu">Halo, <b>' . e($u['nama']) . '</b> (' . e($u['level']) . '). ' . $pesan[$u['level']] . '</div>';
kaki();
