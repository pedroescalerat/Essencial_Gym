# Reportes

`admin/reportes.php` invoca los siete procedimientos de `gimnasio_db` mediante `CALL`, valida fechas y estados con listas permitidas y muestra los resultados con escape HTML.

| Reporte | Procedimiento |
| --- | --- |
| Resumen del gimnasio | `sp_reporte_resumen_gimnasio` |
| Ganancias por período | `sp_reporte_ganancias_periodo` |
| Ingresos por membresía | `sp_reporte_ingresos_por_membresia` |
| Asistencias a clases | `sp_reporte_asistencias_clase` |
| Carga de coaches | `sp_reporte_carga_coaches` |
| Estado de aparatos | `sp_reporte_aparatos_estado` |
| Socios sin registros | `sp_reporte_socios_sin_registros` |

La página requiere el permiso `ver_finanzas` y la cuenta MySQL debe tener `EXECUTE` en cada procedimiento.
