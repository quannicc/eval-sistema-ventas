# EVAL · Sistema de ventas e inventario

Aplicación web para una distribuidora de envases: tienda en línea, portal de clientes y panel interno para ventas, bodega y despacho.

Proyecto universitario desarrollado en equipo. Todos los usuarios, clientes, proveedores y ventas incluidos son ficticios, y los pagos son simulados.

![Catálogo de la tienda](docs/catalogo.png)

## Qué hace

- **Tienda:** catálogo con filtros, precio por volumen, carrito, compra con boleta o factura y seguimiento del pedido.
- **Portal de cliente:** datos de la empresa, historial y estado de sus pedidos.
- **Panel interno:** resumen de ventas, pedidos, inventario, despacho y entregas, con acceso según el rol.
- **Mantenedores (CRUD):** productos, categorías, clientes, proveedores, compras, ventas, envíos, viajes, camiones, usuarios y roles, entre otros.

| Panel de ventas | Inventario y alertas |
|---|---|
| ![Resumen de ventas](docs/panel.png) | ![Inventario](docs/inventario.png) |

## Tecnologías

PHP 8, PDO, MySQL/MariaDB, HTML y CSS. Código organizado por módulos en Modelo, Vista y Controlador, sin framework.

## Base de datos

El archivo [`database/eval_db.sql`](database/eval_db.sql) incluye 16 tablas relacionadas, 6 procedimientos almacenados y 8 triggers.

- La venta, su detalle y el envío se crean en una sola transacción: si falta stock, no queda nada a medias.
- Los triggers descuentan o reponen stock y generan alertas al bajar del mínimo.
- Cada intento de pago queda registrado, aprobado o rechazado.
- Al anular una venta, el stock se repone.

## Seguridad

- Contraseñas con bcrypt y consultas preparadas con PDO.
- Permisos por rol en cada módulo.
- Protección CSRF en tienda, portal, perfil, panel e inicio de sesión.

## Cómo ejecutarlo

1. Instala [XAMPP](https://www.apachefriends.org/) e inicia Apache y MySQL.
2. Copia esta carpeta como `C:\xampp\htdocs\eval`.
3. En phpMyAdmin, crea una base llamada `eval_db` con cotejamiento `utf8mb4_general_ci`.
4. Importa `database/eval_db.sql`.
5. Abre `http://localhost/eval/`.

La configuración usa el usuario `root` sin contraseña, el valor por defecto de XAMPP. Si el tuyo es distinto, cámbialo en `config/conexion.php` y en el `modelo.php` de cada módulo.

### Cuentas de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| SuperAdmin | superadmin@eval.example | Admin123 |
| Administrador | admin@eval.example | Admin123 |
| Bodeguero | bodega@eval.example | Bodega123 |
| Repartidor | reparto@eval.example | Reparto123 |
| Cliente | mesaverde@cliente.example | Cliente123 |

Son solo para uso local. Cámbialas antes de instalar el sistema en un servidor.

## Mejoras pendientes

- Extender la protección CSRF a los mantenedores.
- Usar una sola conexión a la base de datos en todos los módulos.
- Integrar una pasarela de pago real.
