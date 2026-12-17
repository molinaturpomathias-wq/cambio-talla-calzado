-- SOLO PARA EL LABORATORIO. Borra operaciones de la simulación y restaura S-7.
USE calzado08;
SET NAMES utf8mb4;
START TRANSACTION;
DELETE FROM movimientos;
DELETE FROM recibidos;
DELETE FROM solicitudes;
UPDATE lineas SET cambiada=0 WHERE id IN (1,2);
DELETE FROM stock;
INSERT INTO stock VALUES(2,1,2),(2,2,1),(2,3,4),(2,4,0),(1,1,5),(1,2,3);
INSERT INTO solicitudes(id,linea,receptora,talla,fisico,token) VALUES(7,1,2,39,'Sin uso','inicial');
INSERT INTO movimientos(actor,solicitud,accion,fecha_operacion) VALUES(3,7,'Registrar','2026-12-16');
COMMIT;
