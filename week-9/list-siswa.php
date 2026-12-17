<?php
require 'config.php';
require 'partials.php';
wajib_admin();
$cari = trim($_GET['cari'] ?? '');
$rows = q('SELECT * FROM siswa WHERE nama LIKE ? OR sekolah LIKE ? ORDER BY id DESC', ["%$cari%", "%$cari%"]);
kepala('Data Siswa'); ?>
<form class="kartu"><label>Cari nama atau sekolah<input name="cari" value="<?= e($cari) ?>"></label><button>Cari</button></form>
<div class="kartu gulir"><table><tr><th>Nama</th><th>L/P</th><th>Sekolah</th><th>Berkas</th><th>Aksi</th></tr>
<?php foreach ($rows as $s): ?>
<tr><td><?= e($s['nama']) ?></td><td><?= e($s['jk']) ?></td><td><?= e($s['sekolah']) ?></td>
<td><?= $s['berkas'] ? "<a href=\"download.php?id={$s['id']}\">Unduh</a>" : '-' ?></td>
<td><a href="form-edit.php?id=<?= $s['id'] ?>">Ubah</a> <a href="cetak.php?id=<?= $s['id'] ?>">Cetak</a>
<form method="post" action="hapus.php" onsubmit="return confirm('Hapus data ini?')"><input type="hidden" name="token" value="<?= token() ?>"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="hapus">Hapus</button></form></td></tr>
<?php endforeach ?>
</table></div>
<?php kaki();
