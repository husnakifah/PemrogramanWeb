<?php
const DB_NAME = 'pweb13';
require 'lib.php';
const LEVEL = ['admin', 'guru', 'siswa'];
function menu(): array {
    $m = ['index.php' => 'Beranda', 'password.php' => 'Ganti password'];
    if (($_SESSION['user']['level'] ?? '') === 'admin') $m['users.php'] = 'Kelola user';
    return $m + ['logout.php' => 'Keluar'];
}
