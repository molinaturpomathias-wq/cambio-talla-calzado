<?php
date_default_timezone_set('America/Lima');
$c = require is_file(__DIR__.'/local.php') ? __DIR__.'/local.php' : __DIR__.'/ejemplo.php';
$db = new PDO("mysql:host={$c['host']};port={$c['puerto']};dbname={$c['base']};charset=utf8mb4",
    $c['usuario'], $c['clave'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
$db->exec("SET time_zone='-05:00'");
