<?php
namespace Tienda;
use DomainException as ErrorCaso;
class ServicioCaso {
    public function __construct(private RepositorioCaso $r,public int $actor,public string $hoy,public bool $ampliar=false){}
    public function ambitos($rol){
        return $this->r->filas('SELECT t.* FROM permisos p JOIN tiendas t ON p.tienda=t.id WHERE cuenta=? AND rol=?',[$this->actor,$rol]);
    }
    private function autorizar($rol,$tienda){
        if(!in_array($tienda,array_column($this->ambitos($rol),'id'),true))
            throw new ErrorCaso('Tu cuenta no tiene permiso en la tienda receptora.',403);
    }
    private function exigir($ok,$mensaje){
        if(!$ok) throw new ErrorCaso($mensaje,409);
    }
    public function compra($codigo){
        if(!$this->ambitos('Vendedor') && !$this->ambitos('Encargado')) throw new ErrorCaso('Consulta restringida.',403);
        return $this->r->filas('SELECT l.*,v.fecha,v.comprobante,t.nombre,a.modelo,a.color,a.talla
          FROM ventas v JOIN tiendas t ON t.id=v.emisora JOIN lineas l ON l.venta=v.id
          JOIN variantes a ON a.id=l.variante WHERE v.comprobante=?',[$codigo]);
    }
    public function bandeja(){
        return $this->r->filas("SELECT s.*,v.comprobante,v.fecha compra,t.nombre,a.modelo,a.color,a.talla original,
          l.vendida,l.cambiada,r.destino,r.motivo,p.rol FROM solicitudes s JOIN permisos p ON p.tienda=s.receptora
          JOIN lineas l ON l.id=s.linea JOIN ventas v ON v.id=l.venta JOIN variantes a ON a.id=l.variante
          JOIN tiendas t ON t.id=s.receptora LEFT JOIN recibidos r ON r.solicitud=s.id
          WHERE p.cuenta=? AND p.rol IN ('Encargado','Vendedor') ORDER BY s.id DESC",[$this->actor]);
    }
    public function inventario($tienda){
        $this->autorizar('Encargado',$tienda);
        return $this->r->filas('SELECT a.*,s.cantidad FROM stock s JOIN variantes a ON a.id=s.variante WHERE s.tienda=? ORDER BY a.id',[$tienda]);
    }
    private function registrar($id,$accion){
        $this->r->ejecutar('INSERT INTO movimientos(actor,solicitud,accion,fecha_operacion) VALUES(?,?,?,?)',[$this->actor,$id,$accion,$this->hoy]);
    }
    public function solicitar(int $linea,int $tienda,int $talla,string $fisico,string $token){
        $this->autorizar('Vendedor',$tienda);
        return $this->r->transaccion(function()use($linea,$tienda,$talla,$fisico,$token){
            $this->exigir(preg_match('/^[0-9a-f]{32}$/D',$token) && in_array($fisico,['Sin uso','Usado'],true),'Datos inválidos.');
            $this->exigir($this->r->filas('SELECT 1 FROM lineas l JOIN variantes a ON a.id=l.variante
              JOIN variantes b ON a.modelo=b.modelo AND a.color=b.color WHERE l.id=? AND b.talla=? AND a.talla<>b.talla FOR UPDATE',[$linea,$talla]),'Revisa la línea y solicita otra talla del mismo modelo y color.');
            $this->exigir(!$this->r->filas('SELECT id FROM solicitudes WHERE token=? FOR UPDATE',[$token]),'Solicitud ya registrada.');
            $this->r->ejecutar('INSERT INTO solicitudes(linea,receptora,talla,fisico,token) VALUES(?,?,?,?,?)',[$linea,$tienda,$talla,$fisico,$token]);
            $id=$this->r->ultimo();
            $this->registrar($id,'Registrar');
            return $id;
        });
    }
    private function recurso($id){
        $s=$this->r->filas('SELECT * FROM solicitudes WHERE id=? FOR UPDATE',[$id])[0]??null;
        if(!$s) throw new ErrorCaso('Solicitud inexistente.',404);
        $this->autorizar('Encargado',(int)$s['receptora']);
        return $s;
    }
    public function confirmarCambio(int $id,int $nueva){
        return $this->r->transaccion(function()use($id,$nueva){
            $s=$this->recurso($id);
            $this->exigir($s['estado']==='Pendiente','El cambio ya se confirmó.');
            $l=$this->r->filas('SELECT l.*,v.fecha,a.modelo,a.color,a.talla FROM lineas l JOIN ventas v ON v.id=l.venta
              JOIN variantes a ON a.id=l.variante WHERE l.id=? FOR UPDATE',[$s['linea']])[0];
            $fecha=new \DateTimeImmutable($l['fecha']);
            $dias=$this->ampliar && $fecha->format('m')==='12' ? 20 : 15;
            $this->exigir($this->hoy >= $l['fecha'] && $this->hoy <= $fecha->modify("+$dias days")->format('Y-m-d'),'Fuera del plazo de cambio.');
            $this->exigir($s['fisico']==='Sin uso','El par presenta uso.');
            $saldo=$l['vendida']-$l['cambiada'];
            $this->exigir($saldo>0,'Sin saldo de cambio.');
            $a=$this->r->filas('SELECT a.*,i.cantidad FROM variantes a JOIN stock i ON i.variante=a.id WHERE a.id=? AND i.tienda=? FOR UPDATE',[$nueva,$s['receptora']])[0]??null;
            $this->exigir($a && $a['modelo']===$l['modelo'] && $a['color']===$l['color'] && $a['talla']==$s['talla'] && $a['talla']!=$l['talla'],'La variante no coincide con la compra o la talla solicitada.');
            $this->exigir($a['cantidad']>0,'Sin stock en la tienda receptora.');
            $this->r->ejecutar('UPDATE stock SET cantidad=cantidad-1 WHERE tienda=? AND variante=?',[$s['receptora'],$nueva]);
            $this->r->ejecutar('UPDATE lineas SET cambiada=cambiada+1 WHERE id=?',[$l['id']]);
            $this->r->ejecutar("UPDATE solicitudes SET estado='Confirmada',fecha=?,nueva=? WHERE id=?",[$this->hoy,$nueva,$id]);
            $this->r->ejecutar('INSERT INTO recibidos(solicitud) VALUES(?)',[$id]);
            $this->registrar($id,$saldo===1?'Confirmar · saldo agotado':'Confirmar · queda saldo');
            return $id;
        });
    }
    public function clasificar(int $id,string $destino,string $motivo){
        return $this->r->transaccion(function()use($id,$destino,$motivo){
            $s=$this->recurso($id);
            $this->exigir(in_array($destino,['Disponible','Merma'],true) && trim($motivo)!=='' && strlen($motivo)<=200,'Indica un destino y un motivo de hasta 200 bytes.');
            $this->exigir($this->r->ejecutar("UPDATE recibidos SET destino=?,motivo=? WHERE solicitud=? AND destino='En revisión'",[$destino,trim($motivo),$id])===1,'El par no está en revisión.');
            if($destino==='Disponible'){
                $original=$this->r->filas('SELECT variante FROM lineas WHERE id=?',[$s['linea']])[0]['variante'];
                $this->r->ejecutar('INSERT INTO stock(tienda,variante,cantidad) VALUES(?,?,1) ON DUPLICATE KEY UPDATE cantidad=cantidad+1',[$s['receptora'],$original]);
            }
            $this->registrar($id,$destino);
            return $id;
        });
    }
    public function resumen(int $tienda,?string $fecha){
        if(!$this->ambitos('Auditoría')) throw new ErrorCaso('Solo para auditoría.',403);
        if($tienda) $this->autorizar('Auditoría',$tienda);
        if($fecha!==null && (\DateTimeImmutable::createFromFormat('!Y-m-d',$fecha) ?: null)?->format('Y-m-d')!==$fecha)
            throw new ErrorCaso('Fecha inválida.',400);
        return $this->r->filas('CALL resumen(?,?,?)',[$this->actor,$tienda,$fecha]);
    }
}
