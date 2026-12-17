<?php
require 'config.php';
wajib();
master('pelanggan', ['nama' => ['Nama', 'text'], 'telepon' => ['Telepon', 'tel'], 'alamat' => ['Alamat', 'text']], 'Pelanggan');
