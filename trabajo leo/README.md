# Sistema MVC de Reservaciones Aéreas (PHP + Tailwind) — listo para XAMPP

**Contenido**:
- `public/` — Punto de entrada (`index.php`) y assets públicos.
- `app/controllers/` — Controladores MVC.
- `app/models/` — Modelos (con PDO y consultas preparadas).
- `app/views/` — Vistas con Tailwind (CDN Play).
- `config/` — `config.php` (conexión DB).
- `database/` — `database.sql` para crear la BD, tablas, usuarios y trigger de auditoría.
- `README.md` — este archivo.

**Requisitos**
- XAMPP (PHP 8+), MySQL
- Colocar la carpeta `travel_mvc_air` dentro de `C:/xampp/htdocs/` y abrir `http://localhost/travel_mvc_air/public/`

**Instrucciones rápidas**
1. Copia la carpeta `travel_mvc_air` a `C:/xampp/htdocs/`.
2. Importa `database/database.sql` en tu phpMyAdmin (o ejecútalo en MySQL).
3. Ajusta `config/config.php` si tus credenciales MySQL son diferentes.
4. Inicia XAMPP (Apache + MySQL). Navega a `http://localhost/travel_mvc_air/public/`
5. Usuarios por defecto:
   - admin@example.com / pass: `admin123` (rol: ADMIN)
   - empleado@example.com / pass: `empleado123` (rol: EMPLEADO)
   - cliente@example.com / pass: `cliente123` (rol: CLIENTE)

**Notas**
- Tailwind se incluye mediante CDN para facilitar pruebas locales.
- Este proyecto es educativo: valida la seguridad antes de usar en producción.
