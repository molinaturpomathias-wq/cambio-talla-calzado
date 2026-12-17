# Pasos · Cambio de talla entre tiendas

Mathias Miguel Molina Turpo · IESTP Benjamín Franklin  
Taller de Programación Web · Actividad 05 · Caso 08

## Acceso con Laragon

Con Apache y MySQL activos, abre [el panel de cambios](http://localhost/Caso08/public/index.php). La ruta del proyecto es `C:\laragon\www\Caso08`. Si la aplicación ya funciona, puedes entrar directamente con las cuentas de práctica.

## Primera instalación desde Visual Studio Code

1. Abre la carpeta Caso08 en Visual Studio Code. Se requiere PHP 8.1 o superior con PDO MySQL y MySQLi, MySQL 8.0.16 o superior y Composer.
2. Si la carpeta `vendor` no existe, ejecuta `composer install` en la terminal de PowerShell.
3. Solo si la base de datos aún no está instalada, ejecuta `cmd /c "mysql -u root < sql\instalar.sql"`. Este archivo crea calzado08, sus diez tablas, los datos de práctica y el procedimiento resumen. La cuenta debe poder crear bases y rutinas.
4. La conexión predeterminada usa 127.0.0.1, puerto 3306 y usuario root sin contraseña. Si tu conexión es distinta, copia `config/ejemplo.php` a `config/local.php` y edita la copia en el editor de Visual Studio Code. Guarda tus credenciales locales fuera de Git.

## Cuentas de práctica

Todas usan la contraseña **Talla08!**. La sesión determina la cuenta. La aplicación lee los permisos vigentes de MySQL.

| Usuario | Rol | Tienda |
|---|---|---|
| puerto | Encargado | Puerto |
| centro | Encargado | Centro |
| venta | Vendedor | Puerto |
| ventacentro | Vendedor | Centro |
| auditor | Auditoría | Ambas |
| audcentro | Auditoría | Centro |

## Demostración de tres minutos

1. Entra con puerto. Busca V-40. Centro vendió un Río Azul 38 el 01/12/2026. Hay una unidad elegible y S-7 ya está pendiente en Puerto. Elige Río Azul T39 y pulsa **Confirmar cambio**. La atención es el 16/12, justo 15 días después.
2. Señala dónde quedó cada par. El 39 pasó de 1 a 0. El 38 sigue en 2 porque el par que volvió está en revisión. El saldo de la venta llegó a 0.
3. Antes de clasificar, sal y entra con auditor. Elige Puerto y 16/12/2026. Filtra, descarga el CSV y compara con pruebas/resumen.csv. La fecha filtra por confirmación y las cantidades reflejan el destino actual.
4. Vuelve con puerto. En S-7 selecciona Disponible, escribe «Inspección conforme» y clasifica. Ahora hay 3 de talla 38. En el informe se verá un recuperado y cero en revisión. Si hubieras elegido Merma, habrían quedado 2 vendibles.
5. Para mostrar el registro sin alterar S-7, usa venta, busca V-41 y solicita la talla 39 sin uso. V-41 tiene dos unidades. La solicitud pendiente no reserva stock. Para confirmarla necesitas stock disponible, así que reinicia la demostración antes de este recorrido si ya consumiste el último 39.
6. Con centro, S-7 no aparece. Abre ?detalle=7 después de public/ para ver el 403. P06 comprueba además la denegación directa del servicio de confirmación.

**Para repetir**, ejecuta sql/reiniciar_demo.sql solamente en la base ficticia calzado08. Elimina las solicitudes, movimientos, devoluciones e inventario de la simulación y restaura los datos operativos de partida. Conserva los contadores automáticos.

## Variación individual de diciembre

Con la cuenta **puerto**, abre [Plazo de diciembre](http://localhost/Caso08/public/diciembre.php). El 1 de diciembre es el día de compra y se cuenta como día cero. Antes de pulsar cada botón, calcula los días transcurridos.

| Fecha de atención | Días | Resultado esperado | Stock azul 38 / 39 |
|---|---:|---|---|
| 21/12/2026 | 20 | Se confirma el cambio y un par pasa a revisión | 2 / 0 |
| 22/12/2026 | 21 | Se rechaza el cambio y S-7 queda pendiente | 2 / 1 |

Cada botón ejecuta el servicio de confirmación con tablas temporales independientes. Se requiere el permiso CREATE TEMPORARY TABLES. El inventario del panel se conserva. La regla habitual de 15 días sigue vigente fuera de la simulación con la configuración de ejemplo.

## Comprobaciones en la terminal de Laragon

Desde la carpeta del proyecto ejecuta cada línea por separado.

```powershell
php pruebas/lectura.php
php pruebas/ejecutar.php
```

La primera consulta usa MySQLi en modo de solo lectura. La segunda crea y elimina una base temporal con prefijo prueba08_ y necesita privilegios de creación, eliminación y TRIGGER. Vuelve al estado inicial entre escenarios. Los resultados se explican en evidencias.md. Los tres SVG de diagramas se abren en el navegador.

## Documentación de la entrega

Consulta [evidencias.md](evidencias.md) para revisar las pruebas P01 a P07, el resultado de la variación individual y la comparación con el CSV. El [README](README.md) reúne los enlaces locales y los diagramas.
