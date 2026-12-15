# Despliegue y revisión del profesor

El proyecto del curso se publicó anteriormente por FTPS. La ruta de revisión registrada es `https://aplicacionesdistribuidas.solucionesinformaticas.pe/Grupo07_ContentAI/02-Codigo_Fuente/`. El grupo administra por separado las credenciales FTPS, las de MySQL y la cuenta del profesor.

## Preparar la publicación

1. Confirma en el panel del alojamiento que la aplicación use PHP 8.2.12 o superior, con PDO MySQL, y que el servidor Apache pueda aplicar las reglas de `.htaccess` de Laravel.
2. Reúne el respaldo de MySQL y conserva la copia del despliegue que ya está disponible para el profesor. Conserva también las imágenes existentes en `frontend/assets/uploads/`.
3. Prepara el proyecto con `composer install --no-dev --prefer-dist --optimize-autoloader`. Si el alojamiento solo ofrece FTPS, ejecuta Composer localmente y sube `vendor/` junto al proyecto privado.
4. Configura el `.env` privado con `APP_ENV=production`, `APP_DEBUG=false`, la dirección pública en `APP_URL` y `SESSION_SECURE_COOKIE=true` si se sirve por HTTPS. Genera `APP_KEY` una sola vez y consérvala entre publicaciones. Usa `SESSION_DRIVER=file` y habilita escritura en `storage/`, `bootstrap/cache/` y el directorio público de imágenes.
5. Usa `DB_DATABASE=rkhklybi_contentai_pyme` junto con el servidor, puerto, usuario y contraseña asignados por el curso. Si la instancia ya cuenta con las 13 tablas de ContentAI y la columna `usuarios.rol_equipo`, puede atender las peticiones con el esquema existente. Con consola y permisos de esquema se puede registrar la migración mediante `php artisan migrate --force`. Para una base vacía sin consola, importa `database/contentai_pyme.sql` desde phpMyAdmin en la base asignada.

## Publicar por FTPS

Si el panel admite ajustar la raíz de publicación o un alias, apunta la ruta de revisión al directorio `public/` del proyecto. Si la ruta pública es fija, deja el proyecto fuera del directorio web y sube solo el contenido de `public/` a la ruta pública. En esa copia de `index.php`, ajusta `$projectPath` a la ruta absoluta del proyecto privado. Sube también el .htaccess de public/ y copia las imágenes existentes de frontend/assets/uploads/ a assets/uploads/.

Prueba primero en una URL temporal del alojamiento con una base de prueba o copia autorizada. Comprueba la portada, el acceso con la cuenta de revisión, la generación por el motor Demo y la biblioteca. Cuando se apruebe la publicación, aplica la misma configuración en la ruta de revisión. Para volver a la entrega anterior, restaura los archivos del despliegue previo y su configuración.

La migración de código se realiza en el repositorio. La publicación y la verificación en el alojamiento del curso quedan pendientes.
