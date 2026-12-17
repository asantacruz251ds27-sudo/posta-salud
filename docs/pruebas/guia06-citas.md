# Pruebas del módulo Citas (Guía 06)

Fecha: 17/12/2026 · Responsable: TU NOMBRE

| Caso | Descripción breve | RF / RN | Resultado | Observación |
|------|-------------------|---------|-----------|-------------|
| CP01 | Recepción: abrir /citas y usar «Citas de hoy» | RF13 | OK | Listado paginado y filtrado por fecha actual |
| CP02 | Filtrar por estado y por profesional | RF13 | OK | Filtros combinables funcionando |
| CP03 | Buscar por apellido o DNI de un paciente | RF13 | OK | Filtra correctamente por relación paciente |
| CP04 | Médico: abrir /citas | RF13, RF03 | OK | Solo ve sus citas; sin filtro de profesional ni botón Programar |
| CP05 | Programar con el formulario vacío | RF10 | OK | Muestra errores en español en los 5 campos |
| CP06 | Programar con fecha de ayer | RN03 | OK | Rechaza fechas pasadas |
| CP07 | Con F12, hora 08:17 | RN02 | OK | Rechaza horas fuera de la cuadrícula de 30 minutos |
| CP08 | Con F12, id de un profesional inactivo | RN04 | OK | Rechaza profesionales inactivos |
| CP09 | Programar una cita válida | RF10, RN02 | OK | Guarda como Pendiente y calcula fin = inicio + 30 min |
| CP10 | Mismo profesional, otro paciente, misma hora | RF11 | OK | Rechaza cruce de horario del profesional |
| CP11 | Mismo paciente, otro profesional, misma hora | RF11 | OK | Rechaza cruce de horario del paciente |
| CP12 | Mismo profesional, la hora contigua | RN02 | OK | Permite citas contiguas (ej. 09:00-09:30 y 09:30-10:00) |
| CP13 | Cancelar una cita y reprogramar su hora | RF11, RF12 | OK | Al cancelar se libera el horario |
| CP14 | Confirmar una cita pendiente | RF12 | OK | Pasa a Confirmada y solo permite Cancelar |
| CP15 | Cancelar una cita confirmada | RF12 | OK | Pasa a Cancelada y oculta botones |
| CP16 | Abrir /citas/ID/edit de una cita cancelada | RN06 | OK | Redirige a la ficha con mensaje de bloqueo |
| CP17 | Editar una cita pendiente sin cambiar nada | RF10 | OK | Actualiza sin falso cruce consigo misma |
| CP18 | Médico: confirmar una cita suya | RF12 | OK | Cambia estado; no ve botón Editar |
| CP19 | Médico: abrir /citas/ID de otro profesional | RF03 | OK | Responde 403 «Esta cita no pertenece a tu agenda.» |
| CP20 | Médico: abrir /citas/create | RF03 | OK | Bloqueado con 403 por middleware de rol |
| CP21 | Médico: abrir /agenda y probar ?medico=3 | RF13 | OK | Muestra siempre su propia agenda |
| CP22 | Recepción: cambiar de profesional y de día en /agenda | RF13 | OK | Actualiza cuadrícula; fines de semana libres |
| CP23 | Recepción: «Programar» en un turno libre | RF10 | OK | Precarga médico, fecha y hora en /citas/create |
| CP24 | Desactivar un profesional con citas y editar una cita suya | RN04 | OK | Obliga a reasignar un profesional activo |