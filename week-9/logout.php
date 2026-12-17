<?php
require 'config.php';
require 'partials.php';
$_SESSION = []; session_destroy();
header('Location: index.php');
