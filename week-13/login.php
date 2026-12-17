<?php
require 'config.php';
$galat = '';
if (kirim()) {
    $u = q('SELECT * FROM users WHERE username = ?', [$_POST['username'] ?? ''])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'nama' => $u['username'], 'level' => $u['level']];
        ke('index.php');
    }
    $galat = 'Username atau password salah.';
}
kepala('Masuk'); ?>
<form method="post" class="kartu"><?= csrf() ?>
<label>Username<input name="username" required></label>
<label>Password<input type="password" name="password" required></label>
<button>Masuk</button> <span class="galat"><?= $galat ?></span></form>
<?php kaki();
