<?php
use Tienda\{RepositorioPDO,ServicioCaso};
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
if (!isset($_SESSION['id'])) {header('Location: ./');exit;}
function h($x){return htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');}
function campos($accion){
    echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'"><input type="hidden" name="accion" value="'.h($accion).'">';
}
require __DIR__.'/../vendor/autoload.php';
$resultados=[];
try {
    require __DIR__.'/../config/conexion.php';
    $repo=new RepositorioPDO($db);
    $actor=(int)$_SESSION['id'];
    $enc=(new ServicioCaso($repo,$actor,'2026-12-16'))->ambitos('Encargado');
    $aud=[];
    if(!in_array(2,array_column($enc,'id'))) throw new DomainException('Ingresa con la cuenta puerto para realizar esta prueba.',403);
    if($_SERVER['REQUEST_METHOD']==='POST'){
        if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??'')) throw new DomainException('Vuelve a abrir la prueba.',403);
        $dia=$_POST['dia']??'';
        if(!in_array($dia,['21','22'],true)) throw new DomainException('Elige una fecha válida.',400);
        // Tablas de sesión. MySQL las elimina al cerrar la conexión.
        foreach(['stock','lineas','solicitudes','movimientos','recibidos','ventas','variantes'] as $tabla){
            $db->exec("CREATE TEMPORARY TABLE `molde_$tabla` LIKE `$tabla`");
            $db->exec("CREATE TEMPORARY TABLE `$tabla` LIKE `molde_$tabla`");
        }
        $db->exec("INSERT INTO variantes VALUES(1,'Río','Azul',38),(2,'Río','Azul',39)");
        $db->exec("INSERT INTO ventas VALUES(1,'V-40','2026-12-01',1)");
        $db->exec("INSERT INTO stock VALUES(2,1,2),(2,2,1)");
        $db->exec("INSERT INTO lineas VALUES(1,1,1,1,0)");
        $db->exec("INSERT INTO solicitudes(id,linea,receptora,talla,fisico,token) VALUES(7,1,2,39,'Sin uso','inicial')");
        $db->exec("INSERT INTO movimientos(actor,solicitud,accion,fecha_operacion) VALUES(3,7,'Registrar','2026-12-16')");
        $servicio=new ServicioCaso($repo,$actor,"2026-12-$dia",true);
        $aceptado=true;
        try{
            $servicio->confirmarCambio(7,2);
        }catch(DomainException $e){
            if($e->getCode()!==409) throw $e;
            $aceptado=false;
            $razon=$e->getMessage();
        }
        $fila=$db->query("SELECT s.estado,l.vendida-l.cambiada AS saldo,r.destino FROM solicitudes s JOIN lineas l ON l.id=s.linea LEFT JOIN recibidos r ON r.solicitud=s.id WHERE s.id=7")->fetch();
        $stock=$db->query('SELECT variante,cantidad FROM stock WHERE tienda=2')->fetchAll(PDO::FETCH_KEY_PAIR);
        $_SESSION['prueba_diciembre']=compact('dia','aceptado','fila','stock')+['razon'=>$razon??''];
        header('Location: diciembre.php?resultado=1',true,303);
        exit;
    }
    if(isset($_GET['resultado'])) $resultados=$_SESSION['prueba_diciembre']??[];
}catch(Throwable $e){
    if($e instanceof DomainException){http_response_code($e->getCode());$error=$e->getMessage();}
    else{error_log((string)$e);http_response_code(500);$error='No se pudo iniciar la prueba. Comprueba que MySQL permita crear tablas temporales.';}
}
require __DIR__.'/../vistas/cabecera.php';
?>
<div class="meta"><a href="./">← Volver al panel</a><span>Puerto · Simulación</span></div>
<?php if(isset($error)):?><section><?=h($error)?></section>
<?php else:?>
<div class="portada"><h1>Plazo de diciembre</h1><p>20 días calendario desde la compra</p>
<svg class="zapato" aria-hidden="true"><use href="#rio"/></svg></div>
<section>
<b class="ref">V-40 · Compra del 01/12/2026 en Centro</b>
<h3>S-7 · Río Azul <span class="tallas">Talla 38 → Talla 39</span></h3>
<p>Puerto recibe el par sin uso. Cada prueba empieza con 2 pares de talla 38 y 1 de talla 39.</p>
<form method="post" action="diciembre.php"><?php campos('probar')?>
<button name="dia" value="21">Probar 21 de diciembre</button>
<button name="dia" value="22">Probar 22 de diciembre</button></form>
</section>
<?php if($resultados): $r=$resultados; $ok=$r['aceptado'];?>
<section aria-live="polite">
<div class="fila"><b>Atención del <?=h($r['dia'])?>/12/2026</b><span class="chip <?=$ok?'verde':'rojo'?>"><?=$ok?'Cambio confirmado':'Cambio rechazado'?></span></div>
<h2><?=((int)$r['dia']-1)?> días desde la compra</h2>
<p><?=$ok?'El cambio se realizó el último día permitido. El par recibido pasa a revisión.':h($r['razon'])?> Solicitud S-7 · <?=h($r['fila']['estado'])?>.</p>
<div class="scroll"><table><tr><td>Tienda</td><td>Stock 38</td><td>Stock 39</td><td>En revisión</td><td>Saldo de V-40</td></tr>
<tr><td>Puerto</td><td><?=h($r['stock'][1])?></td><td><?=h($r['stock'][2])?></td><td><?=$r['fila']['destino']==='En revisión'?1:0?></td><td><?=h($r['fila']['saldo'])?></td></tr></table></div>
</section>
<?php endif?>
<p>Esta simulación usa tablas temporales de MySQL. El inventario del panel se conserva.</p>
<?php endif?></main></body></html>
