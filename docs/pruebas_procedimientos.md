# Procedimientos de reportes

`admin/reportes.php` llama los siete procedimientos de gimnasio con `CALL` y parámetros preparados. Cada filtro se valida y los resultados se escapan al mostrarse.

Procedimientos comprobados en la conexión local:

- `sp_reporte_aparatos_estado`
- `sp_reporte_asistencias_clase`
- `sp_reporte_carga_coaches`
- `sp_reporte_ganancias_periodo`
- `sp_reporte_ingresos_por_membresia`
- `sp_reporte_resumen_gimnasio`
- `sp_reporte_socios_sin_registros`

Los diez procedimientos de Farmacia VidaPlus se excluyen porque el esquema de Essencial Gym no contiene sus tablas ni reglas de negocio.
