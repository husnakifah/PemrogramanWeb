<?php
require 'config.php';
require 'partials.php';
$s = cari_siswa($_GET['id'] ?? 0);
if (!admin() && ($_SESSION['milik'] ?? 0) !== (int) $s['id']) { http_response_code(403); exit('Akses ditolak.'); }
kepala('Bukti Pendaftaran'); ?>
<div class="kartu"><table>
<?php foreach (['id' => 'Nomor', 'nama' => 'Nama', 'alamat' => 'Alamat', 'jk' => 'Jenis kelamin', 'agama' => 'Agama', 'sekolah' => 'Sekolah asal', 'dibuat' => 'Tanggal daftar'] as $k => $l): ?>
<tr><th><?= $l ?></th><td><?= e($s[$k]) ?></td></tr>
<?php endforeach ?>
</table><button class="noprint" onclick="print()">Cetak</button></div>
<?php kaki();
