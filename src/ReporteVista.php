<?php
namespace Tienda;
class ReporteVista extends ReporteCaso {
    public function render(array $filas):void {
        echo '<div class="scroll"><table>';
        foreach($this->tabla($filas) as $row){
            echo '<tr>';
            foreach($row as $v) echo '<td>'.htmlspecialchars((string)$v).'</td>';
            echo '</tr>';
        }
        echo '</table></div>';
    }
}
