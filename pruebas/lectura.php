<?php
if(PHP_SAPI!=='cli') exit;
$c=require is_file(__DIR__.'/../config/local.php')?__DIR__.'/../config/local.php':__DIR__.'/../config/ejemplo.php';
$m=new mysqli($c['host'],$c['usuario'],$c['clave'],$c['base'],$c['puerto']);
$m->set_charset('utf8mb4');
$m->begin_transaction(MYSQLI_TRANS_START_READ_ONLY);
foreach(['solicitudes','lineas','stock','recibidos','movimientos'] as $tabla){
    echo "\n$tabla\n";
    foreach($m->query("SELECT * FROM $tabla ORDER BY 1,2") as $fila)
        echo json_encode($fila,JSON_UNESCAPED_UNICODE)."\n";
}
$m->rollback();
