# Despliegue del curso

## Entrega de la base

Enviar `database/contentai_pyme_con_ejemplos.sql` al profesor. Incluye esquema y publicaciones con imágenes incrustadas. El administrador crea o selecciona la base asignada e importa el archivo con respaldo previo si ya contiene datos. No hace falta enviar ambos SQL.

La cuenta destinataria indicada en `SET @correo_destino` debe existir y tener una empresa. En una instalación nueva: importar esquema, desplegar app, registrar la cuenta de prueba y crear su empresa, después reimportar el mismo SQL para incorporar los ejemplos. No se incluyen contraseñas ni se crean cuentas desde esta exportación.

Solicitar nombre de base, host, puerto, usuario y contraseña MySQL; además URL pública, carpeta remota y acceso FTPS/SFTP. Son accesos distintos. No registrar sus valores en Git ni en esta memoria.

## Archivos del servidor

1. Confirmar PHP 8.2 o superior, extensiones requeridas por Composer (incluyendo pdo_mysql y curl), y carpeta pública configurada en `public/`. Mantener el resto del proyecto fuera del directorio público.
2. Conectar el cliente de transferencia al protocolo, host y puerto entregados por el profesor. Usar FTPS o SFTP según admita el servidor.
3. Subir app/, bootstrap/, config/, database/migrations/, public/, resources/, routes/, storage/ (estructura vacía de cachés, sesiones, vistas y logs), artisan, composer.json y composer.lock. Incluir database/contentai_pyme.sql fuera de public/ porque la migración lo consulta.
4. Instalar dependencias con `composer install --no-dev --optimize-autoloader` en el servidor. Si solo hay transferencia de archivos, preparar vendor/ en una copia local de despliegue y subirlo también; comprobar compatibilidad con PHP del servidor. No subir .git/, node_modules/, memoria/, registros, sesiones ni cachés locales; el SQL con ejemplos se entrega por separado.
5. Crear el .env exclusivo del servidor a partir de .env.example con APP_ENV=production, APP_DEBUG=false, APP_URL igual a la URL final y las cinco variables DB_* proporcionadas. No usar las credenciales locales de XAMPP. Las claves API se configuran allí por separado.
6. Para una instalación nueva, generar APP_KEY una sola vez con `php artisan key:generate`; si solo hay FTP, generarla en la copia local de despliegue. Conservar APP_KEY si se actualiza una instalación existente. No copiar cachés locales de bootstrap/cache/.
7. Dar al proceso PHP permiso de escritura en storage/, bootstrap/cache/ y public/assets/uploads/. No usar permisos 777 indiscriminadamente. Con terminal en el servidor, ejecutar `php artisan config:clear` y `php artisan view:clear` tras configurar.
8. Abrir la URL, comprobar registro/inicio de sesión, empresa, Biblioteca e imágenes. Para IA real, configurar el proveedor y probar una generación. Importar SQL no configura las claves API.

La ruta remota exacta y el document root dependen del servidor y siguen pendientes. No mover public/index.php a la raíz. Si solo hay acceso a una carpeta web de alumnos, coordinar con el profesor la ubicación privada y el document root antes de subir .env y vendor/.

Referencia: https://laravel.com/docs/12.x/deployment
