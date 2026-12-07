# Revisión de índices

Se revisaron los índices que corresponden a las consultas frecuentes del sistema y se comprobó su plan con `EXPLAIN` en `gimnasio_db`.

| Consulta revisada | Índice elegido | Tipo de acceso | Resultado |
| --- | --- | --- | --- |
| Buscar socio por correo (`usuarios.email`) | `uq_usuarios_email` | `const` | Búsqueda única, estimación de una fila |
| Consultar registros por socio (`registros.id_usuario`) | `fk_registros_id_usuario_restrict` | `ref` | Usa el índice de la llave foránea |
| Filtrar pagos por rango de fecha y tipo | `idx_registros_fecha_tipo` | `range` | Usa el índice compuesto para el rango temporal |
| Consultar asistencias de una clase (`registros.id_clase`) | `fk_registros_id_clase` | `ref` | Usa el índice de la llave foránea |

Los planes se ejecutaron contra la base local activa. La tabla `registros` tiene pocos datos de muestra, así que la cantidad estimada de filas no representa una carga real de producción. No se añadieron índices adicionales: las consultas revisadas ya aprovechan índices existentes y más índices aumentarían el costo de escritura sin evidencia de una consulta lenta.

Para repetir la revisión, abre Dataflare, selecciona `gimnasio_db` y ejecuta:

```sql
EXPLAIN SELECT id_usuario FROM usuarios WHERE email = 'correo-de-prueba@example.com';

EXPLAIN SELECT id_registro FROM registros WHERE id_usuario = 1;

EXPLAIN SELECT id_registro
FROM registros
WHERE fecha_hora >= '2026-12-01 00:00:00'
  AND fecha_hora < '2027-01-01 00:00:00'
  AND tipo_registro = 'Pago Mensualidad';

EXPLAIN SELECT id_registro FROM registros WHERE id_clase = 1;
```

`EXPLAIN` es de solo lectura. Para el correo, usa un valor que exista en la tabla al comprobar visualmente el plan; un correo inexistente puede ser resuelto por MySQL como una tabla constante vacía y no mostrar la misma fila del plan.
