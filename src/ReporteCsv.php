<?php
namespace Tienda;
class ReporteCsv extends ReporteCaso {
    public function render(array $filas):void {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="cambios.csv"');
        $out=fopen('php://output','w');
        fwrite($out,"\xEF\xBB\xBF");
        foreach($this->tabla($filas) as $row) fputcsv($out,$row,';','"','');
        fclose($out);
    }
}
