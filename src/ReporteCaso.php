<?php
namespace Tienda;
abstract class ReporteCaso {
    protected function tabla($filas){
        $tabla=[['Tienda','Fecha','Confirmados','En revisión','Recuperados','Merma']];
        $total=['Total','',0,0,0,0];
        foreach($filas as $fila){
            $tabla[]=$v=array_values($fila);
            for($i=2;$i<6;$i++) $total[$i]+=$v[$i];
        }
        $tabla[]=$total;
        return $tabla;
    }
    abstract public function render(array $filas):void;
}
