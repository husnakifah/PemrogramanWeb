<?php
require 'config.php';
if (!kirim()) ke('form-daftar.php');
q('INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?,?,?,?,?)', data_siswa());
ke('index.php?sukses=1');
