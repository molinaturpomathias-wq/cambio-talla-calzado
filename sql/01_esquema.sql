CREATE DATABASE IF NOT EXISTS calzado08 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calzado08;
SET NAMES utf8mb4;
SET default_storage_engine=InnoDB;
CREATE TABLE tiendas(id INT PRIMARY KEY, nombre VARCHAR(40) UNIQUE NOT NULL);
CREATE TABLE cuentas(id INT PRIMARY KEY, usuario VARCHAR(40) UNIQUE NOT NULL, clave VARCHAR(255) NOT NULL);
CREATE TABLE permisos(cuenta INT, tienda INT, rol ENUM('Vendedor','Encargado','Auditoría'),
 PRIMARY KEY(cuenta,tienda,rol), FOREIGN KEY(cuenta) REFERENCES cuentas(id), FOREIGN KEY(tienda) REFERENCES tiendas(id));
CREATE TABLE variantes(id INT PRIMARY KEY, modelo VARCHAR(50) NOT NULL, color VARCHAR(40) NOT NULL,
 talla INT NOT NULL, UNIQUE(modelo,color,talla));
CREATE TABLE stock(tienda INT, variante INT, cantidad INT UNSIGNED NOT NULL, PRIMARY KEY(tienda,variante),
 FOREIGN KEY(tienda) REFERENCES tiendas(id), FOREIGN KEY(variante) REFERENCES variantes(id));
CREATE TABLE ventas(id INT PRIMARY KEY, comprobante VARCHAR(30) NOT NULL UNIQUE, fecha DATE NOT NULL,
 emisora INT NOT NULL, FOREIGN KEY(emisora) REFERENCES tiendas(id));
CREATE TABLE lineas(id INT PRIMARY KEY,venta INT NOT NULL,variante INT NOT NULL,vendida INT UNSIGNED NOT NULL,
 cambiada INT UNSIGNED NOT NULL DEFAULT 0, CHECK(vendida>0 AND cambiada<=vendida),
 FOREIGN KEY(venta) REFERENCES ventas(id), FOREIGN KEY(variante) REFERENCES variantes(id));
CREATE TABLE solicitudes(id INT AUTO_INCREMENT PRIMARY KEY,linea INT NOT NULL,receptora INT NOT NULL,
 talla INT NOT NULL, fisico ENUM('Sin uso','Usado') NOT NULL,estado ENUM('Pendiente','Confirmada') NOT NULL DEFAULT 'Pendiente',
 nueva INT, fecha DATE, token CHAR(32) UNIQUE NOT NULL,
 FOREIGN KEY(linea) REFERENCES lineas(id), FOREIGN KEY(receptora) REFERENCES tiendas(id),
 FOREIGN KEY(nueva) REFERENCES variantes(id), INDEX(receptora,fecha));
CREATE TABLE recibidos(solicitud INT PRIMARY KEY,destino ENUM('En revisión','Disponible','Merma') NOT NULL DEFAULT 'En revisión',
 motivo VARCHAR(200), FOREIGN KEY(solicitud) REFERENCES solicitudes(id));
CREATE TABLE movimientos(id INT AUTO_INCREMENT PRIMARY KEY, actor INT NOT NULL, solicitud INT NOT NULL,
 accion VARCHAR(50) NOT NULL, fecha_operacion DATE NOT NULL, registrado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(actor) REFERENCES cuentas(id), FOREIGN KEY(solicitud) REFERENCES solicitudes(id));
CREATE PROCEDURE resumen(IN p_actor INT, IN p_tienda INT, IN p_fecha DATE) READS SQL DATA
 SELECT t.nombre AS Tienda,s.fecha AS Fecha,COUNT(*) AS Confirmados,
 SUM(r.destino='En revisión') AS Revision,SUM(r.destino='Disponible') AS Recuperados,SUM(r.destino='Merma') AS Merma
 FROM solicitudes s JOIN recibidos r ON r.solicitud=s.id JOIN tiendas t ON t.id=s.receptora
 JOIN permisos p ON p.tienda=t.id AND p.cuenta=p_actor AND p.rol='Auditoría'
 WHERE s.estado='Confirmada' AND (p_tienda=0 OR p_tienda=t.id) AND (p_fecha IS NULL OR s.fecha=p_fecha)
 GROUP BY t.id,t.nombre,s.fecha ORDER BY s.fecha,t.nombre;
