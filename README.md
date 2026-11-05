# PeruSport - Sistema de Gestión de Torneos Multideporte

Proyecto desarrollado para la asignatura **Lenguaje de Programación III** (Docente: Mg. Omar Sulca Correa).

## 1. Descripción del Sistema
PeruSport es una plataforma web para la administración de torneos multideporte (Fútbol, Básquetbol, Tenis y eSports), generación de fixtures automatizados y control de tablas de posiciones.

## 2. Tipos de Usuario y Credenciales de Prueba (Seeder)
Para la evaluación del Hito 1, se ejecutó el seeder con los siguientes usuarios de prueba:

| Rol de Usuario | Correo Electrónico | Contraseña | Descripción de Permisos |
| :--- | :--- | :--- | :--- |
| **Organizador (Admin)** | `organizador@perusport.com` | `password` | Crea torneos, inscribe equipos, genera fixture y carga marcadores. |
| **Cliente / Participante** | `participante@perusport.com` | `password` | Consulta torneos, ve fixtures y tablas de posiciones en modo lectura. |
| **Invitado** | N/A (Sin sesión) | N/A | Acceso limitado a la vista de bienvenida e inicio de sesión. |

> **Comando para regenerar credenciales:** `php artisan migrate:fresh --seed`

## 3. Instrucciones de Instalación Local
1. Clonar el repositorio: `git clone https://github.com/MARTEL_ALVAREZ/perusport.git`
2. Instalar dependencias backend: `composer install`
3. Instalar dependencias frontend: `npm install && npm run build`
4. Copiar archivo de entorno: `cp .env.example .env`
5. Generar clave de aplicación: `php artisan key:generate`
6. Configurar la base de datos MySQL en `.env`
7. Ejecutar migraciones y seeders: `php artisan migrate:fresh --seed`
8. Iniciar el servidor: `php artisan serve`