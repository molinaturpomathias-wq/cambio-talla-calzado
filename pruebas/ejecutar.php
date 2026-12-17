<?php
use Tienda\{ServicioCaso,RepositorioPDO};
if(PHP_SAPI!=='cli') exit;
require __DIR__.'/../vendor/autoload.php';
require __DIR__.'/../config/conexion.php';
$nombre='prueba08_'.bin2hex(random_bytes(5));
function comprobar($ok,$mensaje='Resultado inesperado'){
    if(!$ok) throw new Exception($mensaje);
}
function rechazo($fn,$code,$texto){
    try{$fn();}catch(Throwable $e){
        comprobar(($code===500?$e instanceof PDOException:$e->getCode()===$code) && str_contains($e->getMessage(),$texto),$e->getMessage());
        return;
    }
    throw new Exception("Faltó el rechazo $texto");
}
function servicio($id=1,$dia=16,$extra=false){
    global $db;
    return new ServicioCaso(new RepositorioPDO($db),$id,"2026-12-$dia",$extra);
}
function foto(){
    global $db;
    $datos=[];
    foreach(['solicitudes','lineas','stock','recibidos','movimientos'] as $t)
        $datos[$t]=$db->query("SELECT * FROM $t ORDER BY 1,2")->fetchAll();
    return $datos;
}
function verificar($caso,$esperado){
    global $db;
    $fila=$db->query("SELECT s.estado,l.cambiada,
        (SELECT cantidad FROM stock WHERE tienda=2 AND variante=1) t38,
        (SELECT cantidad FROM stock WHERE tienda=2 AND variante=2) t39,
        COALESCE(r.destino,'-') destino,(SELECT COUNT(*) FROM movimientos) historial
        FROM solicitudes s JOIN lineas l ON l.id=s.linea LEFT JOIN recibidos r ON r.solicitud=s.id WHERE s.id=7")->fetch();
    $real=implode(' | ',$fila);
    comprobar($real===$esperado,"$caso: $real");
    echo "$caso OK | $real\n";
}
function iniciar(){
    global $db,$nombre;
    $db->exec("DROP DATABASE IF EXISTS `$nombre`");
    $sql=str_replace('calzado08',$nombre,file_get_contents(__DIR__.'/../sql/instalar.sql'));
    $db->exec($sql);
    $db->exec("USE `$nombre`");
}
$base='Pendiente | 0 | 2 | 1 | - | 1';
$bien='Confirmada | 1 | 2 | 0 | En revisión | 2';
try{
    iniciar();
    $p=servicio();
    $p->confirmarCambio(7,2);
    rechazo(fn()=>$p->confirmarCambio(7,2),409,'ya se confirmó');
    verificar('P01',$bien);
    $filas=servicio(4)->resumen(2,'2026-12-16');
    comprobar(array_map('strval',array_values($filas[0]))===['Puerto','2026-12-16','1','1','0','0']);
    comprobar(servicio(5)->resumen(0,null)===[]);
    rechazo(fn()=>servicio(5)->resumen(2,null),403,'permiso');
    iniciar();
    rechazo(fn()=>servicio(1,17)->confirmarCambio(7,2),409,'plazo');
    verificar('P02',$base);
    iniciar();
    rechazo(fn()=>$p->confirmarCambio(7,3),409,'variante');
    verificar('P03',$base);
    iniciar();
    $db->exec('UPDATE stock SET cantidad=2 WHERE tienda=2 AND variante=2');
    $id=servicio(3)->solicitar(1,2,39,'Sin uso',bin2hex(random_bytes(16)));
    $p->confirmarCambio(7,2);
    rechazo(fn()=>$p->confirmarCambio($id,2),409,'saldo');
    comprobar($db->query("SELECT estado FROM solicitudes WHERE id=$id")->fetchColumn()==='Pendiente');
    verificar('P04','Confirmada | 1 | 2 | 1 | En revisión | 3');
    iniciar();
    $p->confirmarCambio(7,2);
    $p->clasificar(7,'Disponible','Conforme');
    rechazo(fn()=>$p->clasificar(7,'Disponible','Reenvío'),409,'revisión');
    verificar('P05','Confirmada | 1 | 3 | 0 | Disponible | 3');
    iniciar();
    $antes=foto();
    rechazo(fn()=>servicio(2)->confirmarCambio(7,2),403,'permiso');
    comprobar($antes===foto());
    verificar('P06',$base);
    iniciar();
    $antes=foto();
    $db->exec("CREATE TRIGGER fallo BEFORE INSERT ON movimientos FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fallo P07'");
    rechazo(fn()=>$p->confirmarCambio(7,2),500,'Fallo P07');
    comprobar($antes===foto());
    verificar('P07a',$base);
    $db->exec('DROP TRIGGER fallo');
    $p->confirmarCambio(7,2);
    verificar('P07b',$bien);
    iniciar();
    servicio(1,21,true)->confirmarCambio(7,2);
    verificar('D21',$bien);
    iniciar();
    rechazo(fn()=>servicio(1,22,true)->confirmarCambio(7,2),409,'plazo');
    verificar('D22',$base);
    iniciar();
    $id=servicio(3)->solicitar(2,2,39,'Sin uso',bin2hex(random_bytes(16)));
    $p->confirmarCambio($id,2);
    comprobar($p->compra('V-41')[0]['cambiada']==1);
    $p->clasificar($id,'Merma','Defecto de fábrica');
    comprobar(servicio(4)->resumen(2,null)[0]['Merma']==1);
    rechazo(fn()=>$p->confirmarCambio(7,2),409,'stock');
    $db->exec("UPDATE solicitudes SET fisico='Usado' WHERE id=7");
    rechazo(fn()=>$p->confirmarCambio(7,2),409,'uso');
    verificar('Extra','Pendiente | 0 | 2 | 0 | - | 4');
}finally{
    $db->exec("DROP DATABASE IF EXISTS `$nombre`");
}
