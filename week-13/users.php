<?php
require 'config.php';
wajib('admin');
$pesan = '';
if (kirim()) {
    if (($_POST['aksi'] ?? '') === 'hapus') {
        if ((int) $_POST['id'] !== (int) $_SESSION['user']['id']) q('DELETE FROM users WHERE id=?', [(int) $_POST['id']]);
    } else {
        $nama = trim($_POST['username'] ?? '');
        $pw = $_POST['password'] ?? '';
        $level = $_POST['level'] ?? '';
        if ($nama === '' || strlen($pw) < 8 || !in_array($level, LEVEL, true)) $pesan = 'Username wajib dan password minimal 8 karakter.';
        else try {
            q('INSERT INTO users (username,password,level) VALUES (?,?,?)', [$nama, password_hash($pw, PASSWORD_DEFAULT), $level]);
        } catch (PDOException) { $pesan = 'Username sudah dipakai.'; }
    }
}
kepala('Manajemen User', menu());
echo '<form class="kartu" method="post">' . csrf() . '<label>Username<input name="username" required></label><label>Password<input type="password" name="password" minlength="8" required></label><label>Level<select name="level">';
foreach (LEVEL as $l) echo "<option>$l</option>";
echo "</select></label><button>Tambah user</button> <span class=\"galat\">$pesan</span></form><div class=\"kartu\"><table><tr><th>Username</th><th>Level</th><th>Aksi</th></tr>";
foreach (q('SELECT * FROM users ORDER BY id') as $r)
    echo '<tr><td>' . e($r['username']) . '</td><td>' . $r['level'] . '</td><td>' . ($r['id'] == $_SESSION['user']['id'] ? 'akun Anda' : tombol('hapus', $r['id'], 'Hapus')) . '</td></tr>';
echo '</table></div>'; kaki();
