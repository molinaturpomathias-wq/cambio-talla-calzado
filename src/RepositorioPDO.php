<?php
namespace Tienda;
class RepositorioPDO implements RepositorioCaso {
    public function __construct(private \PDO $db){}
    private function consulta($sql,$p){
        $q=$this->db->prepare($sql);
        $q->execute($p);
        return $q;
    }
    public function filas(string $sql,array $p=[]):array {
        $q=$this->consulta($sql,$p);
        $rows=$q->fetchAll();
        $q->closeCursor();
        return $rows;
    }
    public function ejecutar(string $sql,array $p=[]):int {
        return $this->consulta($sql,$p)->rowCount();
    }
    public function ultimo():int {return (int)$this->db->lastInsertId();}
    public function transaccion(callable $operacion):mixed {
        $this->db->beginTransaction();
        try {
            $valor=$operacion();
            $this->db->commit();
            return $valor;
        } catch(\Throwable $e) {
            if($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
