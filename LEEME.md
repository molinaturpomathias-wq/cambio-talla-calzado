# Pasos · Cambio de talla entre tiendas

Mathias Miguel Molina Turpo · IESTP Benjamín Franklin  
Taller de Programación Web · Actividad 05 · Caso 08

## Inicio con Laragon

1. Extrae la carpeta Caso08 en C:\laragon\www. Comprueba que public esté directamente dentro de Caso08. En Laragon inicia Apache y MySQL. Usa PHP 8.1 o superior con PDO MySQL y MySQLi, y MySQL 8.0.16 o superior. Se probó con PHP 8.4 y MySQL 8.4.
2. En HeidiSQL, abre la sesión local. En Archivo → Cargar archivo SQL, elige sql/instalar.sql en UTF-8. Ejecuta todo con F9 una sola vez sobre una instalación nueva. Crea calzado08, el procedimiento resumen y los datos. Necesitas permiso para crear bases y rutinas. Los archivos 01 y 02 son las dos partes del mismo instalador. Evita ejecutarlos de nuevo.
3. La configuración de ejemplo usa 127.0.0.1, puerto 3306, usuario root y clave vacía. Si usas otra conexión, copia config/ejemplo.php como config/local.php y edita la copia. Estas credenciales son para prácticas locales.
4. Abre http://localhost/Caso08/public/ en tu navegador. El ZIP incluye el cargador generado por Composer. Si partes de un clon Git, abre la terminal en la raíz del clon y ejecuta `composer install`. También puedes iniciar el sitio con `php -S 127.0.0.1:8080 -t public` y entrar a http://127.0.0.1:8080/. Mantén el proyecto en tu equipo y usa public como raíz web.
5. Si aparece un error 500, revisa las credenciales, el puerto y el registro PHP. Si aparece 403 al entrar, comprueba que PHP pueda escribir en session.save_path y que el navegador acepte cookies.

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

## Variación del docente

Antes de ejecutar, predice el resultado. El 01/12 es el día cero. El 21/12 han pasado 20 días y entra en el plazo ampliado. El 22/12 han pasado 21 y se rechaza. La ampliación depende del mes de la compra.

Copia config/ejemplo.php como config/local.php si aún no lo hiciste. Cambia diciembre20 a true y fecha a '2026-12-21'. Confirma S-7. Restaura la simulación, cambia fecha a '2026-12-22' y vuelve a intentar. Para P02 usa false y '2026-12-17'. Al finalizar vuelve a false y '2026-12-16'. Para ensayar un cambio de dato, pon a cero la cantidad de stock en tienda 2 y variante 2. Incluso el día 21 debe fallar por falta de existencias.

## Comprobaciones en la terminal de Laragon

Desde la carpeta del proyecto ejecuta cada línea por separado.

```powershell
php pruebas/lectura.php
php pruebas/ejecutar.php
```

La primera consulta usa MySQLi en modo de solo lectura. La segunda crea y elimina una base temporal con prefijo prueba08_ y necesita privilegios de creación, eliminación y TRIGGER. Vuelve al estado inicial entre escenarios. Los resultados se explican en evidencias.md. Los tres SVG de diagramas se abren en el navegador.

## GitHub

Crea un repositorio vacío llamado cambio-talla-calzado en tu cuenta de GitHub. Déjalo sin README, licencia ni .gitignore iniciales. Desde C:\laragon\www\Caso08 ejecuta las líneas siguientes. La segunda carpeta debe estar libre. El historial corresponde a la versión entregada. Si ya editaste el ZIP, copia tus cambios de código al clon antes de publicarlos y regístralos con un commit propio. Mantén config/local.php fuera de Git.

```powershell
git clone historial.bundle ../CalzadoGit
cd ../CalzadoGit
git log --oneline
git remote set-url origin https://github.com/molinaturpomathias-wq/cambio-talla-calzado.git
git push -u origin main
```

Si cambias el nombre o la cuenta, sustituye la URL por la que muestre GitHub. Verifica que el docente tenga acceso y entrega la URL del repositorio junto con el ZIP. El archivo historial.bundle se incluye en el ZIP y el repositorio excluye vendor porque Composer lo regenera.

## Prueba rápida de diciembre desde el panel

Entra con puerto y pulsa **Probar plazo de diciembre**. Primero explica por qué el 21 es el último día válido. Prueba el 21 y el 22 por separado. Los botones ejecutan confirmarCambio sobre tablas temporales con la solicitud S-7 y el comprobante V-40. Cada intento parte del inventario inicial, incluso si S-7 ya fue clasificada en la tienda. Se necesita el permiso CREATE TEMPORARY TABLES. Para esta opción no se cambia la configuración ni se reinicia la base.
