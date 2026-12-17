<?php
require 'config.php';
wajib();
if (kirim()) {
    if (($_POST['aksi'] ?? '') === 'maju') {
        // Proses -> Selesai -> Diambil
        q("UPDATE transaksi SET status = IF(status='Proses','Selesai','Diambil') WHERE id=?", [(int) $_POST['id']]);
    } else {
        $l = q('SELECT harga FROM layanan WHERE id=?', [(int) $_POST['layanan']])->fetch();
        $berat = (float) $_POST['berat'];
        // total dihitung di server, tidak percaya nilai dari browser
        if ($l && $berat > 0) q('INSERT INTO transaksi (pelanggan_id,layanan_id,berat,total) VALUES (?,?,?,?)', [(int) $_POST['pelanggan'], (int) $_POST['layanan'], $berat, round($berat * $l['harga'])]);
    }
    ke('transaksi.php');
}
kepala('Transaksi', MENU);
echo '<form class="kartu" method="post">' . csrf();
foreach (['pelanggan', 'layanan'] as $t) {
    echo '<label>' . ucfirst($t) . "<select name=\"$t\" required>";
    foreach (q("SELECT id,nama FROM $t ORDER BY nama") as $r) echo "<option value=\"{$r['id']}\">" . e($r['nama']) . '</option>';
    echo '</select></label>';
}
echo '<label>Berat (kg)<input name="berat" type="number" min="0.1" step="0.1" required></label><button>Simpan transaksi</button></form><div class="kartu"><table><tr><th>No</th><th>Pelanggan</th><th>Layanan</th><th>Kg</th><th>Total</th><th>Status</th></tr>';
foreach (q('SELECT t.*, p.nama pelanggan, l.nama layanan FROM transaksi t JOIN pelanggan p ON p.id=pelanggan_id JOIN layanan l ON l.id=layanan_id ORDER BY t.id DESC') as $r) {
    echo "<tr><td>{$r['id']}</td><td>" . e($r['pelanggan']) . '</td><td>' . e($r['layanan']) . "</td><td>{$r['berat']}</td><td>" . rp($r['total']) . "</td><td>{$r['status']} " . ($r['status'] !== 'Diambil' ? tombol('maju', $r['id'], 'Lanjut') : '') . '</td></tr>';
}
echo '</table></div>'; kaki();
