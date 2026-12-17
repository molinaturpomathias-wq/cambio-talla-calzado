# Evidencias · Actividad 05 / Caso 08

Versión ejecutada para todas las filas **e66316b**. PHP 8.4.28, MySQL Community 8.4.13, Chromium 131. Datos ficticios. La fecha operativa se inyecta desde el servidor y el historial conserva también el instante real de escritura.

## Estado inicial común I

V-40, Centro, 01/12/2026, una unidad Río Azul 38, cero cambiadas. S-7 pendiente en Puerto, talla 39, sin uso. Puerto tiene 2 azules 38, 1 azul 39 y 4 negros 39. No hay recibidos y existe un movimiento de registro. Atención del 16/12 salvo indicación. Cada fila parte de I, excepto los pasos que expresamente se encadenan.

## Resultados de pruebas/ejecutar.php

En la última columna se lee el estado de S-7, unidades cambiadas en V-40, stock azul 38 y 39 de Puerto, destino del recibido S-7 y total de movimientos. El archivo pruebas/resultados.txt contiene la salida. Los conflictos 409 y el 403 son códigos de las excepciones que el controlador convierte en respuestas HTTP. P07 provoca una excepción PDO que el controlador trata como 500.

| Prueba y requisito | Cuenta y pasos sobre I | Esperado | Resultado real y estado MySQL |
|---|---|---|---|
| P01 · RF03/05 | puerto, confirmar 7 con variante 2 y reenviar. auditor, filtrar Puerto el 16 | Aceptar una vez, rechazar reenvío, un confirmado en revisión | OK, 409 en reenvío. Confirmada · 1 · 2/0 · En revisión · 2 |
| P02 · RF03 | puerto, atender el 17/12 | 409 por superar 15 días | OK, 409. Pendiente · 0 · 2/1 · sin par · 1 |
| P03 · RF03 | puerto, ofrecer variante 3 negra 39 | 409 por color aunque hay stock | OK, 409. Pendiente · 0 · 2/1 · sin par · 1 |
| P04 · RF02/03 | Subir azul 39 a 2. venta registra otra solicitud para línea 1. puerto confirma S-7 y luego la segunda | Solo la primera consume saldo. Queda un 39 | OK, segunda pendiente, 409 por saldo. Confirmada · 1 · 2/1 · En revisión · 3 |
| P05 · RF04 | puerto, confirmar y clasificar Disponible dos veces indicando motivo | Solo se suma un 38 | OK, segundo intento 409. Confirmada · 1 · 3/0 · Disponible · 3 |
| P06 · RF03/CU06 | centro, intentar el mismo 7 y variante 2 de P01 | 403, sin efectos | OK, 403. Pendiente · 0 · 2/1 · sin par · 1. Coinciden todas las filas antes y después |
| P07a · RF03 | puerto, instalar disparador temporal y confirmar | Error y reversión completa | OK, excepción PDO. Pendiente · 0 · 2/1 · sin par · 1. Cinco tablas idénticas |
| P07b · RF03 | Continuar P07a, retirar disparador y repetir | Confirmación válida | OK. Confirmada · 1 · 2/0 · En revisión · 2 |
| D21 · R01 ampliada | puerto, activar ampliación y atender el 21/12 | Aceptar día 20 | OK. Confirmada · 1 · 2/0 · En revisión · 2 |
| D22 · R01 ampliada | puerto, activar ampliación y atender el 22/12 | Rechazar día 21 | OK, 409. Pendiente · 0 · 2/1 · sin par · 1 |
| Extra · RF01–05 | venta solicita 39 para V-41 de dos unidades. puerto confirma, clasifica Merma y ensaya S-7 sin stock y luego con uso. auditor consulta | V-41 conserva un saldo, merma sin alta y dos rechazos | OK. V-41 con 1 cambiada y 1 merma. S-7 pendiente · 0 · 2/0 · sin par · 4 |

## Navegador y comparación

En Chromium se inició sesión con puerto, se confirmó S-7 y se comprobó la redirección 303 al detalle. Con auditor se filtró Puerto y 16/12/2026. Se leyó el CSV descargado con separador de punto y coma y se comparó cada celda con el HTML, incluyendo encabezados y total. Coincidieron. Con puerto se clasificó como Disponible y con venta se buscó V-41 y se creó una pendiente. La cuenta audcentro no obtiene filas para Puerto y el filtro explícito de esa tienda se rechaza en el servicio.

| Salida | Confirmados | En revisión | Recuperados | Merma |
|---|---:|---:|---:|---:|
| Puerto, pantalla y CSV | 1 | 1 | 0 | 0 |
| Total, pantalla y CSV | 1 | 1 | 0 | 0 |

[Antes](pruebas/antes.png) · [Confirmación](pruebas/confirmacion.png) · [Resumen](pruebas/resumen.png) · [CSV](pruebas/resumen.csv) · [Disponible](pruebas/disponible.png)

## Cómo defender el diseño

- **Permiso.** ServicioCaso::recurso bloquea la solicitud y lee solicitudes.receptora. La cruza con permisos para la cuenta de sesión y el rol Encargado. En P01 y P06 la compra procede de Centro. Solo puerto está autorizado para S-7. La identidad del encargado nunca llega en el formulario.
- **Saldo.** SELECT FOR UPDATE bloquea también la línea común a las dos solicitudes. El saldo es vendida menos cambiada. Un saldo de uno pasa a cero y el movimiento indica agotamiento. Con dos queda uno. El CHECK de lineas impide superar lo vendido.
- **Reenvío.** El navegador sigue un 303 a GET. Cada alta lleva un token único. La confirmación requiere Pendiente y cada solicitud tiene de cero a un recibido porque recibidos.solicitud es clave primaria y foránea. Para clasificar, el UPDATE exige En revisión y se comprueba que afecte una fila antes de incrementar existencias.
- **P07.** El disparador BEFORE INSERT en movimientos ejecuta SIGNAL SQLSTATE '45000' después de modificar stock, línea, solicitud y recibido. RepositorioPDO::transaccion captura la excepción y ejecuta rollBack sobre la misma conexión. La función foto compara las cinco tablas completas. Al eliminar el disparador, el mismo caso se confirma.
- **Reporte.** El procedimiento resumen restringe por permisos, tienda y fecha. ReporteCaso calcula una tabla con totales y ReporteVista y ReporteCsv la presentan. El CSV conserva los filtros aplicados.
- **Uso de IA.** Se utilizó ChatGPT para generar código, pruebas y documentación. Una sugerencia fue condicionar la clasificación al estado En revisión. Se incorporó la comprobación de filas afectadas antes de sumar stock. P05 confirmó el ajuste al repetir Disponible y observar 3 pares en lugar de 4.

## Variación de diciembre en el navegador

Prueba adicional ejecutada en Chromium con PHP 8.4 y MySQL 8.4. Se utilizó la cuenta puerto. La página diciembre.php llama al mismo servicio con una fecha fija y tablas temporales. Las capturas provienen del entorno de pruebas del proyecto.

- [21 de diciembre](pruebas/D21.png). Al cumplirse 20 días de la compra, se aceptó el cambio. El stock azul de talla 39 pasó de 1 a 0 y quedó un par en revisión.
- [22 de diciembre](pruebas/D22.png). Con 21 días transcurridos, el sistema rechazó la operación por plazo vencido. La solicitud quedó pendiente y se conservó el par de talla 39.

Al volver al panel se verificó que la solicitud original seguía pendiente en la base usada para la comprobación.
