#  Prueba Manuales - Hito 2

| N.º |  prueba | Pasos | Resultado esperado / obtenido | Estado |
| :---: | :--- | :--- | :--- | :---: |
| 1 | Registro sin nombre | Enviar el formulario de participante con el campo vacío. | Bloquea el envío y muestra mensaje de validación indicando campo obligatorio. | Aprobado |
| 2 | Inscripción de equipo válida | Escribir nombre del participante ("ratonero fc") y presionar "+ Agregar Participante". | Registra el equipo en BD, vincula al torneo y actualiza la lista dinámicamente. | Aprobado |
| 3 | Límite máximo de inscritos | Intentar registrar un quinto equipo en un torneo con máximo 4 cupos. | Bloquea la acción con mensaje "El torneo alcanzó el límite máximo de participantes". | Aprobado |
| 4 | Consulta de torneos activos | Navegar a `/torneos`. | Carga la lista de torneos activos registrados en la base de datos por los Seeders. | Aprobado |
| 5 | Acceso al detalle del torneo | Hacer clic sobre un torneo en el catálogo. | Redirecciona a `/torneos/{id}/equipos` mostrando los participantes inscritos. | Aprobado |