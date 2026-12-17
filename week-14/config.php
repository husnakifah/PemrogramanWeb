<?php
const DB_NAME = 'pweb14';
require 'lib.php';
const JUDUL = 'DAFTAR SISWA KELAS IX JURUSAN REKAYASA PERANGKAT LUNAK';
function siswa_rpl(): array { return q("SELECT * FROM siswa WHERE kelas='IX' AND jurusan='RPL' ORDER BY nama")->fetchAll(); }
