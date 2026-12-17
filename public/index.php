<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
function h($x){return htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');}
function campos($accion,$id=0){
    echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'"><input type="hidden" name="accion" value="'.h($accion).'"><input type="hidden" name="id" value="'.(int)$id.'">';
}
ob_start();
try{
    require __DIR__.'/../vendor/autoload.php';
    require __DIR__.'/../config/conexion.php';
    (new Tienda\Controlador(new Tienda\RepositorioPDO($db),$c))->atender();
}catch(Throwable $e){
    ob_clean();
    $codigo=$e instanceof DomainException?$e->getCode():500;
    if($codigo===500) error_log((string)$e);
    http_response_code($codigo);
    require __DIR__.'/../vistas/cabecera.php';
    echo '<section><small>AVISO · '.$codigo.'</small><h2>'.($codigo===500?'No se completó la operación. Revisa la conexión, las tablas y el registro de PHP.':h($e->getMessage())).'</h2><a href="./">Volver al inicio</a></section></main>';
}
