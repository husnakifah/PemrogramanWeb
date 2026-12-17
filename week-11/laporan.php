<?php
require 'config.php';
wajib('admin'); kepala('Laporan Pendapatan', MENU);
echo '<div class="kartu"><table><tr><th>Tanggal</th><th>Transaksi</th><th>Pendapatan</th></tr>';
$semua = 0;
foreach (q('SELECT DATE(tanggal) tgl, COUNT(*) n, SUM(total) jml FROM transaksi GROUP BY tgl ORDER BY tgl DESC') as $r) {
    $semua += $r['jml'];
    echo "<tr><td>{$r['tgl']}</td><td>{$r['n']}</td><td>" . rp($r['jml']) . '</td></tr>';
}
echo '<tr><th colspan="2">Total</th><th>' . rp($semua) . '</th></tr></table></div>'; kaki();
