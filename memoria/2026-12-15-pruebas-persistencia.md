# Validación de la API y persistencia · 15 de diciembre de 2026

La suite de integración levanta Laravel por HTTP, crea una base temporal con las migraciones del proyecto y consulta MariaDB desde un cliente independiente. Al finalizar elimina esa base y las imágenes creadas por la prueba.

| Caso | Acción y resultado observado |
| --- | --- |
| Sesión y registro | Registro correcto, sesión recuperada y un solo usuario tras repetir el registro. Los errores de sesión, ruta, método, correo duplicado, CSRF y validación devuelven JSON con mensaje y el código HTTP esperado. |
| Datos del negocio | Alta de empresa, creación y edición de catálogo, públicos y campañas, y actualización de marca. Se contrastaron valores SQL con las lecturas de la API. |
| Contenido | El texto del generador Demo coincidió byte por byte con la respuesta almacenada. La edición produjo una segunda versión. La aprobación y las métricas de la evaluación quedaron asociadas al contenido. |
| Archivos | Se subieron avatar, logo e imagen de publicación. Se comprobó su lectura HTTP y la ruta guardada en las tablas correspondientes. |
| Equipo | La invitación creó un miembro, el cambio de rol se reflejó en SQL, el reenvío sustituyó la clave temporal, el primer acceso completó el perfil y la baja eliminó el miembro. Una consulta administrativa como empleado devolvió 403. |
| Administración | Se verificaron el archivado lógico, el plan y ciclo, la creación de un comprobante simulado, el titular de pago, el nombre del espacio, el nombre del usuario y el acceso tras cambiar la contraseña. |

Pasaron las comprobaciones de las 44 combinaciones de método y ruta de la API, las 9 pruebas de frontend y la revisión de sintaxis de 32 archivos JavaScript. Los códigos observados en la suite incluyen 200, 201, 401, 403, 404, 405, 409, 419 y 422.

## Repetición

Desde la raíz, con PHP, Composer instalado en el proyecto, Node.js con fetch y MariaDB local, ejecuta `npm run test:api`. Por defecto utiliza XAMPP en 127.0.0.1, puerto 3307, y una cuenta local con permisos para crear y eliminar bases. Se pueden configurar `TEST_MYSQL_BIN`, `TEST_DB_PORT`, `TEST_DB_USER` y `TEST_DB_PASSWORD`. Para el frontend ejecuta `npm test` y `npm run check`.

Las sesiones locales usan archivos. La preferencia de panel plegado vive en el navegador. Las exportaciones de datos y del video WebM generan descargas. La prueba automatizada recorre la API con el proveedor Demo. El recorrido visual en navegador y los proveedores externos quedan fuera de esta ejecución.
