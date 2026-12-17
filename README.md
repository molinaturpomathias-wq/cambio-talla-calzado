# Pasos · Cambio de talla en una tienda de calzado

**Mathias Miguel Molina Turpo** · Taller de Programación Web · Actividad 05, caso 08  
IESTP Benjamín Franklin · Moquegua

El sistema permite recibir en Puerto un par vendido en Centro. El encargado verifica la solicitud, entrega la talla nueva y decide si el par devuelto se reincorpora al inventario o se registra como merma.

![Devolución en revisión](pruebas/confirmacion.png)

## Abrir en Laragon

Extrae la carpeta Caso08 directamente en `C:\laragon\www`. Inicia Apache y MySQL y abre [Pasos](http://localhost/Caso08/public/index.php). En una instalación nueva importa `sql/instalar.sql` una sola vez. Si ya existe la base calzado08 con sus tablas y registros, conserva la instalación actual. Si falta la carpeta `vendor`, ejecuta `composer install`.

Todas las cuentas de práctica usan la clave **Talla08!**. Inicia sesión antes de abrir el enlace de cada prueba.

| Cuenta | Función | Enlace local |
|---|---|---|
| venta | Consultar la compra V-41 y solicitar la talla 39 | [Comprobante](http://localhost/Caso08/public/index.php?codigo=V-41) |
| puerto | Confirmar S-7 y clasificar la devolución | [Detalle](http://localhost/Caso08/public/index.php?detalle=7) |
| centro | Verificar la restricción de acceso a S-7 | [Acceso restringido](http://localhost/Caso08/public/index.php?detalle=7) |
| auditor | Contrastar los totales de Puerto con el CSV | [Resumen](http://localhost/Caso08/public/index.php?tienda=2&fecha=2026-12-16) |
| puerto | Comparar los días 21 y 22 sin cambiar datos del panel | [Plazo de diciembre](http://localhost/Caso08/public/diciembre.php) |

## Documentación

- [Instalación y demostración](LEEME.md)
- [Resultados de las pruebas y explicación técnica](evidencias.md)
- [Reporte CSV para Excel](pruebas/resumen.csv)
- Diagramas de [casos de uso](diagramas/usos.svg), [secuencia](diagramas/secuencia.svg) y [clases](diagramas/clases.svg).
