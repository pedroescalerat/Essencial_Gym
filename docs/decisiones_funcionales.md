# Decisiones funcionales

- Una inscripción web crea la cuenta, pero deja su membresía como `Vencida` hasta que recepción registra un pago. El trigger del pago la activa y extiende su vigencia.
- El sistema registra pagos confirmados en recepción; no procesa tarjetas ni tiene pasarela en línea.
- El proyecto implementa el dominio de un gimnasio. El esquema no incorpora tablas de medicamentos, compras farmacéuticas o envíos.
- Una cuenta debe tener una contraseña válida de al menos 12 caracteres antes de que el personal pueda iniciar sesión.
- Los pagos deben coincidir con el precio vigente del plan asignado; cada pago confirmado activa o extiende la fecha de vencimiento.
- La asistencia requiere una membresía activa con vencimiento vigente. Si un plan o socio tiene historial asociado, la llave foránea evita borrarlo.
- La recuperación del portal usa tokens aleatorios, de un solo uso y con vencimiento a 30 minutos; la base guarda únicamente el hash.
