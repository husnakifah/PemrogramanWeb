<?php
require 'config.php';
wajib();
$pesan = '';
if (kirim()) {
    $id = $_SESSION['user']['id'];
    $u = q('SELECT password FROM users WHERE id=?', [$id])->fetch();
    if (!password_verify($_POST['lama'] ?? '', $u['password'])) $pesan = 'Password lama salah.';
    elseif (strlen($_POST['baru'] ?? '') < 8) $pesan = 'Password baru minimal 8 karakter.';
    else { q('UPDATE users SET password=? WHERE id=?', [password_hash($_POST['baru'], PASSWORD_DEFAULT), $id]); $pesan = 'Password berhasil diganti.'; }
}
kepala('Ganti Password', menu()); ?>
<form class="kartu" method="post"><?= csrf() ?><label>Password lama<input type="password" name="lama" required></label><label>Password baru<input type="password" name="baru" minlength="8" required></label><button>Simpan</button> <?= $pesan ?></form>
<?php kaki();
