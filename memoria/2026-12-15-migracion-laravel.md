# 2026-12-15 · Migración a Laravel

## Cambios

- Se instaló Laravel 12.77.0 mediante Composer. El archivo de dependencias se resolvió para PHP 8.2.12, la versión disponible en XAMPP.
- La API se registra en `routes/web.php`. Laravel gestiona las peticiones, las respuestas JSON, los errores, las sesiones y la protección CSRF. Los controladores, servicios y repositorios están en `app/`.
- La interfaz de HTML, CSS y JavaScript pasó a `public/frontend/` con sus módulos y vistas. El cliente usa rutas relativas a `/api/` y obtiene un token CSRF antes de modificar datos.
- Laravel configura la conexión MySQL. Los repositorios conservan las tablas, las consultas PDO y las transacciones de la aplicación. La migración usa las definiciones del SQL del curso y agrega `usuarios.rol_equipo` si falta. Las peticiones de administración y equipo dejaron de modificar el esquema.
- Se mantuvieron los proveedores Demo, OpenAI y Gemini, los hashes de autenticación existentes y las rutas relativas de las imágenes. El esquema del curso sigue disponible en `database/contentai_pyme.sql`.

## Comprobaciones

- Composer validó los requisitos instalados con PHP 8.2.12. Artisan inició y registró las rutas de todos los módulos.
- Pasaron las 9 pruebas JavaScript, la sintaxis de 32 archivos JavaScript y la de 55 archivos PHP.
- La migración se ejecutó con éxito en una base MariaDB vacía y en otra con el SQL del curso importado, ambas aisladas del alojamiento.
- El recorrido HTTP cubrió portada, CSRF, registro, inicio y cierre de sesión, empresa, catálogo, generación Demo, biblioteca, edición y versiones, aprobación, evaluación, consultas de administración y equipo, y carga y lectura de una imagen.

## Pendientes de publicación

- Confirmar la versión de PHP y las opciones de Apache del alojamiento del curso. Publicar primero en una ruta temporal y después comprobar el acceso del profesor en la ruta de revisión.
- Mantener las credenciales FTPS, MySQL, del profesor y las claves externas en el canal privado del grupo.
- OpenAI y Gemini se conservaron como integraciones configurables. La comprobación funcional se hizo con el motor Demo.

Consulta la [guía de despliegue del curso](despliegue-curso.md) para continuar.
