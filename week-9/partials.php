<?php
function kepala(string $judul): void { ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?></title><link rel="stylesheet" href="assets/style.css"></head><body>
<nav><a href="index.php">Beranda</a><a href="form-daftar.php">Daftar</a>
<?php if (admin()): ?><a href="list-siswa.php">Data siswa</a><a href="logout.php">Keluar</a><?php else: ?><a href="login.php">Admin</a><?php endif ?></nav>
<main><h1><?= e($judul) ?></h1>
<?php }
function kaki(): void { echo '</main></body></html>'; }
function form_siswa(string $aksi, array $s = []): void { ?>
<form class="kartu" action="<?= e($aksi) ?>" method="post" enctype="multipart/form-data">
<input type="hidden" name="token" value="<?= token() ?>">
<input type="hidden" name="id" value="<?= e($s['id'] ?? '') ?>">
<label>Nama<input name="nama" maxlength="100" required value="<?= e($s['nama'] ?? '') ?>"></label>
<label>Alamat<textarea name="alamat" maxlength="255" required><?= e($s['alamat'] ?? '') ?></textarea></label>
<label>Jenis kelamin<select name="jk"><option value="L">Laki-laki</option><option value="P" <?= ($s['jk'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option></select></label>
<label>Agama<select name="agama"><?php foreach (AGAMA as $a): ?><option <?= ($s['agama'] ?? '') === $a ? 'selected' : '' ?>><?= $a ?></option><?php endforeach ?></select></label>
<label>Sekolah asal<input name="sekolah" maxlength="100" required value="<?= e($s['sekolah'] ?? '') ?>"></label>
<label>Berkas (PDF/JPG/PNG, maks 2 MB)<input type="file" name="berkas" accept=".pdf,.jpg,.jpeg,.png"></label>
<button>Simpan</button>
</form>
<?php }
