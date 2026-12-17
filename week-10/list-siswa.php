<?php
require 'config.php';
kepala('Data Pendaftar', MENU);
echo '<div class="kartu"><table><tr><th>Nama</th><th>Alamat</th><th>L/P</th><th>Agama</th><th>Sekolah</th><th>Aksi</th></tr>';
foreach (q('SELECT * FROM calon_siswa ORDER BY id DESC') as $s) {
    echo '<tr><td>' . e($s['nama']) . '</td><td>' . e($s['alamat']) . '</td><td>' . e($s['jenis_kelamin'][0]) . '</td><td>' . e($s['agama']) . '</td><td>' . e($s['sekolah_asal'])
        . '</td><td><a href="form-edit.php?id=' . $s['id'] . '">Ubah</a> ' . tombol('hapus', $s['id'], 'Hapus', 'hapus.php') . '</td></tr>';
}
echo '</table></div>'; kaki();
