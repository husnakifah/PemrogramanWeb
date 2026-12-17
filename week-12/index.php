<?php
require 'config.php';
// validasi, potong tengah ke rasio 3:4, simpan ulang sebagai JPEG
function simpan_foto(array $f): string {
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024) throw new RuntimeException('Unggah foto maksimal 2 MB.');
    $info = getimagesize($f['tmp_name']);
    if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png'], true)) throw new RuntimeException('Format harus JPG atau PNG.');
    [$w, $h] = $info;
    if ($w < 300 || $h < 400 || $w * $h > 25_000_000) throw new RuntimeException('Ukuran foto minimal 300x400 piksel dan tidak lebih dari 25 MP.');
    $asal = imagecreatefromstring(file_get_contents($f['tmp_name']));
    if (!$asal) throw new RuntimeException('Gambar rusak.');
    $cw = (int) min($w, $h * 3 / 4);
    $ch = (int) ($cw * 4 / 3);
    $hasil = imagecreatetruecolor(354, 472);
    imagefill($hasil, 0, 0, imagecolorallocate($hasil, 255, 255, 255));
    imagecopyresampled($hasil, $asal, 0, 0, intdiv($w - $cw, 2), intdiv($h - $ch, 2), 354, 472, $cw, $ch);
    $nama = bin2hex(random_bytes(12)) . '.jpg';
    if (!imagejpeg($hasil, __DIR__ . "/uploads/$nama", 90)) throw new RuntimeException('Gagal menyimpan foto.');
    return $nama;
}
$pesan = '';
if (kirim()) {
    if (($_POST['aksi'] ?? '') === 'hapus') {
        $r = q('SELECT foto FROM pendaftar WHERE id=?', [(int) $_POST['id']])->fetch();
        if ($r) { q('DELETE FROM pendaftar WHERE id=?', [(int) $_POST['id']]); @unlink(__DIR__ . '/uploads/' . $r['foto']); }
        ke('index.php');
    }
    try {
        $nama = trim($_POST['nama'] ?? '') ?: throw new RuntimeException('Nama wajib diisi.');
        q('INSERT INTO pendaftar (nama,foto) VALUES (?,?)', [$nama, simpan_foto($_FILES['foto'])]);
        ke('index.php');
    } catch (RuntimeException $x) { $pesan = $x->getMessage(); }
}
kepala('Upload Pas Foto 3x4'); ?>
<form class="kartu" method="post" enctype="multipart/form-data"><?= csrf() ?>
<label>Nama<input name="nama" required maxlength="80"></label>
<label>Pas foto (JPG/PNG, maks 2 MB)<input type="file" name="foto" id="foto" accept="image/jpeg,image/png" required></label>
<img id="pratinjau" class="foto" alt="" hidden>
<p class="galat"><?= e($pesan) ?></p><button>Unggah</button></form>
<div class="kartu"><table><tr><th>Foto</th><th>Nama</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM pendaftar ORDER BY id DESC') as $r): ?>
<tr><td><img class="foto" src="uploads/<?= e($r['foto']) ?>" alt="Foto <?= e($r['nama']) ?>"></td><td><?= e($r['nama']) ?></td><td><?= tombol('hapus', $r['id'], 'Hapus') ?></td></tr>
<?php endforeach ?></table></div>
<script>
foto.onchange = () => {
  const f = foto.files[0];
  pratinjau.hidden = !f;
  if (f) pratinjau.src = URL.createObjectURL(f);
};
</script>
<?php kaki();
