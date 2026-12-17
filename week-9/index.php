<?php
require 'config.php';
require 'partials.php';
kepala('Pendaftaran Siswa Baru'); ?>
<div class="kartu"><p>Total pendaftar: <b><?= q('SELECT COUNT(*) FROM siswa')->fetchColumn() ?></b></p>
<p><a href="form-daftar.php">Isi formulir pendaftaran</a></p></div>
<?php kaki();
