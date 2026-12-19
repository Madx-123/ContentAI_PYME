# ContentAI-PYME

Aplicación web de la Universidad Nacional del Santa, Aplicaciones Distribuidas I, Grupo 07. Permite generar contenido comercial a partir del contexto de una MIPYME y gestionarlo desde la biblioteca hasta las evaluaciones.

## Ejecutar en local

Requiere PHP 8.2.12 o superior con PDO MySQL, Composer y MySQL/MariaDB. Node.js solo se usa para las comprobaciones del frontend. En Windows puedes utilizar el PHP y MySQL de XAMPP.

1. Ejecuta estos comandos desde el repositorio en PowerShell.

   ~~~powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ~~~

   Si ya tienes un archivo .env, conserva tus valores y completa los campos de la plantilla.

2. Crea la base vacía contentaipyme (utf8mb4_unicode_ci) en tu instancia local, o usa la base existente si contiene tus datos. Configura en .env los valores DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME y DB_PASSWORD de esa instancia.
3. Instala el esquema con una de estas opciones:
   - phpMyAdmin: selecciona la base e importa database/contentai_pyme.sql. El mismo archivo sirve para el hosting compartido, sobre la base asignada.
   - Consola: php artisan migrate.

   El SQL se puede volver a importar sin perder datos y actualiza bases instaladas con versiones anteriores.
4. Ejecuta php artisan serve y abre http://127.0.0.1:8000/, o usa Apache de XAMPP.
5. Registra una cuenta local desde la aplicación. Configura un negocio y crea su catálogo para probar el Estudio IA. Selecciona el motor Demo para generar texto sin claves externas.

En XAMPP, abre http://localhost/ContentAI-PYMES/ con Apache en el puerto 80. Esa dirección redirige a public/ con mod_rewrite y AllowOverride habilitados. El MySQL de XAMPP usa el puerto 3306; si usas otra instancia, actualiza DB_PORT en .env.

## Conexión con la IA

config/contentai.php es el único archivo de conexión con la IA, y lee sus valores de .env. Para conectar un proveedor real, completa OPENAI_API_KEY o GEMINI_API_KEY en .env y, si quieres, AI_PROVIDER (auto, openai, gemini o demo). Mientras no haya claves, el Estudio IA usa el motor demo, que redacta con los datos reales del negocio. Cada solicitud queda registrada en la tabla generaciones, con el proveedor, el modelo, los tokens, la duración y el error si falló.

## Organización

- resources/views/ contiene la entrada y las vistas Blade. public/ contiene los recursos JavaScript, CSS e imágenes. El cliente se conecta a /api/ bajo la misma ruta de publicación.
- routes/web.php registra la API con sesiones y CSRF de Laravel.
- app/Modules/ contiene los controladores, servicios y repositorios de cada módulo.
- app/Services/ contiene el armado de contexto y la generación Demo, OpenAI y Gemini.
- database/ conserva el SQL del curso y la migración de Laravel para instalar el esquema en la base configurada.
- memoria/ conserva el contexto de cambios, comprobaciones y pasos de despliegue del equipo.

## Verificaciones

Ejecuta npm run check, npm test, php artisan route:list y composer check-platform-reqs. El recorrido de demostración incluye registrar una cuenta, crear una empresa, generar contenido, editarlo en la biblioteca y guardar su evaluación. La facturación del proyecto es una simulación.

## Entrega al profesor

Consulta [el despliegue del curso](memoria/despliegue-curso.md) para la ruta de revisión, el acceso privado, la base asignada y los pasos por FTPS. La [memoria del proyecto](memoria/README.md) documenta los avances y el estado de la migración.
