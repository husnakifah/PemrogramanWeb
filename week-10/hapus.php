<?php
require 'config.php';
if (kirim()) q('DELETE FROM calon_siswa WHERE id = ?', [(int) $_POST['id']]);
ke('list-siswa.php');
