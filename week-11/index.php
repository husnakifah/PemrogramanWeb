<?php
require 'config.php';
wajib(); kepala('LaundryCrafty', MENU);
foreach (STATUS as $s) echo "<div class=\"kartu\">Cucian berstatus $s: <b>" . q('SELECT COUNT(*) FROM transaksi WHERE status=?', [$s])->fetchColumn() . '</b></div>';
kaki();
