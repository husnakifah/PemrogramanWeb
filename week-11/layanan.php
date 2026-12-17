<?php
require 'config.php';
wajib('admin');
master('layanan', ['nama' => ['Nama layanan', 'text'], 'harga' => ['Harga per kg', 'number']], 'Layanan');
