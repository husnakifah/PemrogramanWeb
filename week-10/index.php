<?php
require 'config.php';
kepala('PPDB: Pendaftaran Siswa Baru', MENU);
if (isset($_GET['sukses'])) echo '<p class="kartu">Pendaftaran berhasil disimpan.</p>';
echo '<div class="kartu">Jumlah pendaftar: <b>' . q('SELECT COUNT(*) FROM calon_siswa')->fetchColumn() . '</b></div>';
kaki();
