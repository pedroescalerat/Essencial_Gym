# Revisión de requisitos adaptados a Essencial Gym

## Alcance que corresponde al proyecto

El texto de referencia describe una farmacia. La aplicación actual administra un gimnasio, así que no se agregan medicamentos, recetas, proveedores, compras farmacéuticas, ventas en línea ni envíos. Se adaptan los controles técnicos y las operaciones equivalentes al dominio de Essencial Gym.

| Requisito de referencia | Equivalente en Essencial Gym |
| --- | --- |
| Clientes y cuentas del portal | `usuarios` (socios) y autenticación web |
| Empleados y roles | `personal` y `roles`, con permisos comprobados en el servidor |
| Ventas y pagos | `registros` de tipo `Pago Mensualidad`; se cobran en recepción |
| Inventario | `aparatos`, estado de servicio y fecha de mantenimiento; no es inventario de productos consumibles |
| Reservas/operación | `clases` y registros de asistencia con control de vigencia y cupo diario |
| Reportes | Los siete procedimientos existentes para socios, pagos, asistencia, coaches y aparatos |
| Recuperar acceso | Token aleatorio de un solo uso enviado por SMTP; se guarda solo su SHA-256 |

## Modelo instalado

La base conserva las siete tablas del gimnasio (`aparatos`, `clases`, `membresias`, `personal`, `registros`, `roles`, `usuarios`) y agrega `recuperacion_contrasenas` para los enlaces temporales de restablecimiento. Las relaciones de `registros` con socios y de socios con planes ahora usan `RESTRICT`, para evitar que se borren pagos, asistencias o la asignación histórica de un plan.

La base tiene cuatro triggers: mantenimiento de aparatos, validación de asistencia, validación de vigencia y monto, y activación de membresía al pagar. Se mantienen los siete procedimientos del proyecto de gimnasio; los diez procedimientos de VidaPlus no corresponden al esquema actual.

## Tecnología y estructura

- PHP 8.3 con PDO y consultas preparadas.
- MySQL 8.4, `utf8mb4` y `utf8mb4_0900_ai_ci`.
- Tailwind CSS 4 compilado a un archivo local; Apache no consulta un CDN.
- Repositorios sencillos para socios y membresías, páginas administrativas separadas y componentes compartidos para sesión y navegación.
- Contraseñas con `password_hash()`/`password_verify()`, CSRF, sesiones HTTP-only y consultas de permisos actuales en cada solicitud administrativa.

## Límites funcionales deliberados

- El portal no cobra en línea. El registro crea una cuenta pendiente; recepción confirma el pago y un trigger activa la vigencia.
- Las asistencias se controlan por clase y día porque el esquema no define instancias individuales de una clase con fecha/hora.
- El esquema y los datos semilla se mantienen en el dominio del gimnasio; los volúmenes de países, medicamentos, clientes y compras de la farmacia no se importan.
- La aplicación usa `essencial_app`, con permisos SQL limitados al esquema, además de `trigger_runner` y `essencial_backup`. Los permisos por función se vuelven a validar en PHP desde `roles`; no se crean credenciales MySQL individuales por cada rol dinámico de la aplicación.

## Decisiones pendientes si la rúbrica exige literalidad

1. Si el docente requiere un usuario MySQL diferente para cada rol de aplicación, habría que definir primero el catálogo estable de roles de Essencial Gym. El proyecto permite roles personalizables y permisos combinables, por eso mantiene una cuenta de aplicación limitada y autoriza cada módulo en PHP.
2. Si el docente exige pagos digitales, pasarela o facturación fiscal, se requiere un proveedor y reglas de negocio que no aparecen en la base existente. El flujo local implementado cobra en recepción.
