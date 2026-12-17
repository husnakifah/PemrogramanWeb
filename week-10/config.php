<?php
const DB_NAME = 'pweb10';
require 'lib.php';
const MENU = ['index.php' => 'Beranda', 'form-daftar.php' => 'Daftar baru', 'list-siswa.php' => 'Data pendaftar'];
const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
function form_siswa(string $aksi, array $s = []): void {
    echo '<form class="kartu" method="post" action="' . $aksi . '">' . csrf() . '<input type="hidden" name="id" value="' . e($s['id'] ?? '') . '">';
    foreach (['nama' => 'Nama', 'alamat' => 'Alamat', 'sekolah_asal' => 'Sekolah asal'] as $k => $l)
        echo "<label>$l<input name=\"$k\" required maxlength=\"" . ($k === 'alamat' ? 255 : 64) . '" value="' . e($s[$k] ?? '') . '"></label>';
    foreach (['jenis_kelamin' => ['Laki-laki', 'Perempuan'], 'agama' => AGAMA] as $k => $opsi) {
        echo '<label>' . ucwords(str_replace('_', ' ', $k)) . "<select name=\"$k\">";
        foreach ($opsi as $o) echo '<option' . (($s[$k] ?? '') === $o ? ' selected' : '') . ">$o</option>";
        echo '</select></label>';
    }
    echo '<button>Simpan</button></form>';
}
function data_siswa(): array {
    $d = [];
    foreach (['nama', 'alamat', 'jenis_kelamin', 'agama', 'sekolah_asal'] as $k) $d[] = trim($_POST[$k] ?? '') ?: exit('Semua kolom wajib diisi.');
    return $d;
}
