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

2. Crea la base vacía contentaipyme en tu instancia local, o usa la base existente si contiene tus datos. Configura en .env los valores DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME y DB_PASSWORD de esa instancia.
3. Ejecuta php artisan migrate y luego php artisan serve. Abre http://127.0.0.1:8000/ o la dirección que muestre Artisan.
4. Registra una cuenta local desde la aplicación. Configura un negocio y crea su catálogo para probar el Estudio IA. Selecciona el motor Demo para generar texto sin claves externas.

En XAMPP, abre http://localhost/ContentAI_PYME/ con Apache en el puerto 80. Esa dirección redirige a public/ con mod_rewrite y AllowOverride habilitados. En el equipo de desarrollo, la base contentaipyme se encuentra en el MySQL de XAMPP por el puerto 3307. Si usas otra instancia, actualiza DB_PORT en .env.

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
