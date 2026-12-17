<?php
require 'config.php';
kepala(JUDUL);
echo '<p class="kartu"><a class="btn" href="laporan.php">Lihat PDF</a> <a class="btn" href="laporan.php?unduh=1">Unduh PDF</a></p><div class="kartu"><table><tr><th>No</th><th>NIS</th><th>Nama</th><th>L/P</th><th>Alamat</th></tr>';
foreach (siswa_rpl() as $i => $s) echo '<tr><td>' . ($i + 1) . '</td><td>' . e($s['nis']) . '</td><td>' . e($s['nama']) . '</td><td>' . $s['jk'] . '</td><td>' . e($s['alamat']) . '</td></tr>';
echo '</table></div>'; kaki();
