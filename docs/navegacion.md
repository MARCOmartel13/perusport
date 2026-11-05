# Matriz de Navegación y Control de Acceso

Documentación de las rutas del sistema, visibilidad del menú y respuesta de protección por tipo de usuario.

| Ruta HTTP | Nombre de Ruta | Invitado (Guest) | Cliente / Participante | Organizador (Admin) | Respuesta si no está autorizado |
| :--- | :--- | :---: | :---: | :---: | :--- |
| `/` | `welcome` | Permitido | Permitido | Permitido | N/A (Pública) |
| `/login` | `login` | Permitido | Redirige | Redirige | Redirige a `/dashboard` |
| `/register` | `register` | Permitido | Redirige | Redirige | Redirige a `/dashboard` |
| `/dashboard` | `dashboard` | Bloqueado | Permitido | Permitido | Redirige a `/login` (`auth`) |
| `/torneos` | `web.torneos.index` | Permitido | Permitido | Permitido | N/A (Pública) |
| `/torneos/crear` | `web.torneos.crear` | Bloqueado | Bloqueado | Permitido | Error `403 Forbidden` |
| `/torneos/{id}/equipos` | `web.torneos.equipos` | Bloqueado | Lectura | Editar / Registrar | Error `403 Forbidden` al modificar |
| `/torneos/{id}/fixture` | `web.torneos.fixture` | Lectura | Lectura | Editar / Guardar | Inputs deshabilitados (`@can`) |
| `/torneos/{id}/posiciones`| `web.torneos.posiciones` | Permitido | Permitido | Permitido | N/A (Pública) |