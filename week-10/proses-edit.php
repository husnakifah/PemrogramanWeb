<?php
require 'config.php';
if (kirim()) q('UPDATE calon_siswa SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?', [...data_siswa(), (int) $_POST['id']]);
ke('list-siswa.php');
