<?php
namespace Tienda;
use DomainException;
class Controlador {
    public function __construct(private RepositorioCaso $r,private array $config){}
    private function redirigir($ruta='./'){
        header('Location: '.$ruta,true,303);
        exit;
    }
    public function atender(){
        $post=$_SERVER['REQUEST_METHOD']==='POST';
        if(!$post && $_SERVER['REQUEST_METHOD']!=='GET') throw new DomainException('Método incorrecto.',405);
        $_SESSION['csrf']??=bin2hex(random_bytes(20));
        if($post){
            if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))) throw new DomainException('Vuelve a abrir el formulario.',403);
            $accion=$_POST['accion']??'';
            if($accion==='salir'){
                session_destroy();
                $this->redirigir();
            }
            if($accion==='entrar'){
                $u=$this->r->filas('SELECT * FROM cuentas WHERE usuario=?',[trim($_POST['usuario']??'')])[0]??null;
                if(!$u || !password_verify($_POST['clave']??'',$u['clave'])) throw new DomainException('Usuario o clave incorrectos.',401);
                session_regenerate_id(true);
                $_SESSION=['id'=>$u['id'],'usuario'=>$u['usuario']];
                $this->redirigir();
            }
        }
        if(!isset($_SESSION['id'])){
            if($post || isset($_GET['csv'])) throw new DomainException('Inicia sesión.',401);
            require __DIR__.'/../vistas/login.php';
            return;
        }
        $s=new ServicioCaso($this->r,$_SESSION['id'],$this->config['fecha']??date('Y-m-d'),$this->config['diciembre20']);
        if($post){
            $id=(int)($_POST['id']??0);
            $ref=match($accion){
                'solicitar'=>$s->solicitar($id,(int)$_POST['tienda'],(int)$_POST['talla'],$_POST['fisico'],$_POST['token']),
                'confirmar'=>$s->confirmarCambio($id,(int)$_POST['nueva']),
                'clasificar'=>$s->clasificar($id,$_POST['destino'],$_POST['motivo']),
                default=>throw new DomainException('Acción inválida.',400)
            };
            $_SESSION['aviso']="Operación guardada en S-$ref.";
            $this->redirigir("./?detalle=$ref#s$ref");
        }
        $aud=$s->ambitos('Auditoría');
        $ventas=$s->ambitos('Vendedor');
        $enc=$s->ambitos('Encargado');
        $tienda=filter_var($_GET['tienda']??0,FILTER_VALIDATE_INT);
        if($tienda===false) throw new DomainException('Tienda inválida.',400);
        $fecha=$_GET['fecha']??$s->hoy;
        if($aud || isset($_GET['csv'])){
            $filas=$s->resumen($tienda,$fecha===''?null:$fecha);
            if(isset($_GET['csv'])){(new ReporteCsv)->render($filas); return;}
        }
        $codigo=trim($_GET['codigo']??'');
        $lineas=$codigo!==''?$s->compra($codigo):[];
        $lista=$s->bandeja();
        if(isset($_GET['detalle']) && !in_array((int)$_GET['detalle'],array_column($lista,'id')))
            throw new DomainException('Solicitud fuera de tu ámbito.',403);
        require __DIR__.'/../vistas/panel.php';
    }
}
