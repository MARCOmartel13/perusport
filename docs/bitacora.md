## Sesión Hito 2 - Módulo Cliente

| Fecha | Actividad realizada | Tiempo | Dificultades y solución |
| :---: | :--- | :---: | :--- |
| 10/11/2026 | Definición de modelos `Torneo` y `Equipo`, migraciones con clave foránea y relaciones Eloquent N:M. | 2.5 hrs | Error de columna `capitan_id` inexistente en MySQL. Se corrigió la migración de `equipos` y se ejecutó `migrate:fresh`. |
| 10/11/2026 | Implementación de `TorneoWebController`, vistas Blade de inscripción y contador de cupos. | 2.0 hrs | Adaptación de la relación pivote `equipo_torneo` para permitir múltiples participantes por torneo. |