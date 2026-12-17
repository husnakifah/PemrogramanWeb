<?php
const DB_NAME = 'pweb11';
require 'lib.php';
const MENU = ['index.php' => 'Dasbor', 'transaksi.php' => 'Transaksi', 'pelanggan.php' => 'Pelanggan', 'layanan.php' => 'Layanan', 'laporan.php' => 'Laporan', 'logout.php' => 'Keluar'];
const STATUS = ['Proses', 'Selesai', 'Diambil'];
function rp($n): string { return 'Rp' . number_format((float) $n, 0, ',', '.'); }
// CRUD sederhana untuk tabel master; $tabel dan $kolom selalu dari kode, bukan input
function master(string $tabel, array $kolom, string $judul): void {
    $pesan = '';
    if (kirim()) {
        try {
            if (($_POST['aksi'] ?? '') === 'hapus') q("DELETE FROM $tabel WHERE id=?", [(int) $_POST['id']]);
            else {
                $v = array_map(fn($k) => trim($_POST[$k] ?? ''), array_keys($kolom));
                if (in_array('', $v, true)) $pesan = 'Semua kolom wajib diisi.';
                elseif (!empty($_POST['id'])) q("UPDATE $tabel SET " . implode('=?,', array_keys($kolom)) . '=? WHERE id=?', [...$v, (int) $_POST['id']]);
                else q("INSERT INTO $tabel (" . implode(',', array_keys($kolom)) . ') VALUES (' . implode(',', array_fill(0, count($v), '?')) . ')', $v);
            }
        } catch (PDOException) { $pesan = 'Data tidak bisa diproses (mungkin masih dipakai transaksi).'; }
    }
    $edit = q("SELECT * FROM $tabel WHERE id=?", [(int) ($_GET['id'] ?? 0)])->fetch() ?: [];
    kepala($judul, MENU);
    echo "<p class=\"galat\">$pesan</p><form class=\"kartu\" method=\"post\" action=\"$tabel.php\">" . csrf() . '<input type="hidden" name="id" value="' . e($edit['id'] ?? '') . '">';
    foreach ($kolom as $k => [$label, $tipe]) echo "<label>$label<input name=\"$k\" type=\"$tipe\" min=\"0\" required value=\"" . e($edit[$k] ?? '') . '"></label>';
    echo '<button>Simpan</button></form><div class="kartu"><table>';
    foreach (q("SELECT * FROM $tabel ORDER BY id DESC") as $r) {
        echo '<tr>';
        foreach (array_keys($kolom) as $k) echo '<td>' . e($r[$k]) . '</td>';
        echo "<td><a href=\"?id={$r['id']}\">Ubah</a> " . tombol('hapus', $r['id'], 'Hapus', "$tabel.php") . '</td></tr>';
    }
    echo '</table></div>'; kaki();
}
