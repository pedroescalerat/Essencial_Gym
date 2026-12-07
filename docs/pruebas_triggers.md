# Verificación de triggers

Los triggers instalados son:

- `tr_aparatos_estado_mantenimiento`: actualiza la fecha de mantenimiento al cambiar el estado.
- `tr_registros_pago_activar_membresia`: activa y extiende la membresía cuando se registra un pago.
- `tr_registros_validar_asistencia`: valida el registro de asistencia a clases.
- `tr_registros_validar_vigencia_pago`: rechaza asistencia vencida, pago sin plan o monto distinto al precio vigente.

La instalación local se comprobó con operaciones dentro de transacciones seguidas de `ROLLBACK`: pago y extensión de fecha, cambio de estado del aparato y asistencia válida. Se confirmó además que un pago con monto incorrecto y una asistencia vencida sean rechazados, y que un pago válido active la membresía. El conteo de filas se mantuvo estable.

No ejecutes estas pruebas sobre operaciones reales sin una base de datos de prueba: el `ROLLBACK` protege las escrituras transaccionales de InnoDB, pero no debe asumirse para objetos no transaccionales.
