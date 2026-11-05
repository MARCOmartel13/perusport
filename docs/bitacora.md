# Bitácora de Desarrollo - Hito 1

| Fecha | Actividad realizada | Responsable | Dificultades y solución |
| :---: | :--- | :--- | :--- |
| 28/10/2026 | Instalación de Laravel 11 y configuración del starter kit Laravel Breeze para la autenticación. | Equipo PeruSport | Conflicto de versión con Node.js. Se actualizó a la versión LTS. |
| 30/10/2026 | Creación de migraciones y DatabaseSeeder con usuarios de prueba (Admin y Cliente). | Equipo PeruSport | Error de tipo de datos en la migración `torneos`. Se corrigió el campo `deporte` a ENUM. |
| 01/11/2026 | Implementación de las vistas Blade con layout compartido en `resources/views/layouts/app.blade.php`. | Equipo PeruSport | Redundancia de código en formularios. Se extrajeron componentes reutilizables. |
| 03/11/2026 | Configuración de la paleta de colores en Tailwind CSS y aplicación del branding. | Equipo PeruSport | Poco contraste en encabezados. Se ajustó el texto a color blanco con `font-bold`. |
| 04/11/2026 | Implementación de `TorneoPolicy` para el control de acceso y protección de rutas. | Equipo PeruSport | Usuarios podían editar marcadores por URL. Se aplicó `Gate::authorize()` en el controlador. | 
