<?php
require 'config.php';
require 'partials.php';
$galat = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_post();
    $a = q('SELECT * FROM admin WHERE username = ?', [$_POST['username'] ?? ''])->fetch();
    if ($a && password_verify($_POST['sandi'] ?? '', $a['sandi'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $a['username'];
        header('Location: list-siswa.php'); exit;
    }
    $galat = 'Username atau password salah.';
}
kepala('Login Admin'); ?>
<form class="kartu" method="post"><input type="hidden" name="token" value="<?= token() ?>">
<label>Username<input name="username" required></label>
<label>Password<input type="password" name="sandi" required></label>
<button>Masuk</button><span class="galat"><?= e($galat) ?></span></form>
<?php kaki();
