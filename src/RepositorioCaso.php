<?php
namespace Tienda;
interface RepositorioCaso {
    public function filas(string $sql,array $p=[]):array;
    public function ejecutar(string $sql,array $p=[]):int;
    public function transaccion(callable $operacion):mixed;
    public function ultimo():int;
}
