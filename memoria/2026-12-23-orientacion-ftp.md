# Orientación de entrega por FTP — 2026-12-23

## Decisiones y comprobaciones

- Se revisaron README, composer.json, .env.example, los .htaccess y la guía de despliegue del curso.
- El usuario indicó la carpeta `GRUPO 07/01 - Codigo_Fuente`. Se propone colocar allí la raíz del proyecto; esa ruta de archivos no determina por sí sola la URL pública.
- Para ejecutar la aplicación se requiere PHP compatible con las dependencias, MySQL, vendor y un .env propio del servidor. El directorio público debe apuntar a public/; si la carpeta del curso ya es pública, se debe resolver la ubicación privada antes de transferir secretos.
- FTP transfiere archivos; la base se importa por separado. La guía existente detalla la importación opcional de ejemplos.

## Pendientes

- Confirmar si la carpeta indicada es para entrega de código o publicación web, su URL y la configuración del servidor.
- No se conectó a FTP, no se desplegó ni se modificó la aplicación. No se registraron credenciales.

## Conservación de acceso e IA

- El usuario solicita conservar sus credenciales actuales al publicar. Los SQL de esquema y ejemplos no trasladan las cuentas existentes: para conservar acceso y datos se necesita una exportación completa de la base local, transferida de forma privada, y los archivos subidos asociados.
- Se comprobó la configuración local mostrando únicamente proveedor, modelos y presencia de claves: Gemini está seleccionado y su modelo configurado es gemini-3.5-flash-lite. No se hizo una nueva llamada al proveedor.
- AIContentGeneratorService da prioridad a la preferencia de proveedor guardada por empresa; las claves y modelos del entorno tienen prioridad sobre los de la base. Por ello AI_PROVIDER por sí solo no impone Gemini a todas las empresas.
- La generación visual actual usa visualBuilder.js para crear un SVG local. El botón de nuevo visual no llama a un proveedor de imágenes; la integración Gemini/OpenAI existente genera texto. También se permite subir una fotografía.
- Pendiente aclarar el error exacto de imágenes y si sucede en local o hosting. No se cambiaron credenciales ni se implementó una integración de imágenes durante esta revisión.

## Actualización desde la arquitectura anterior

- El usuario aclara que el docente actualizará una BD existente de la versión sin Laravel. La exportación completa local no es necesaria para conservar las cuentas que ya existen en esa BD remota.
- Se comparó el SQL actual con el commit 4c1a206 (FinalSegundaUnidad), anterior a 47bad1b (MigracionLaravel). Los cambios estructurales observados son la tabla migrations y las columnas/índice de seguimiento de generaciones; el SQL actual contiene sus operaciones de actualización y conserva la actualización condicional de rol_equipo.
- Se revisaron ambas migraciones PHP y se confirmó que el SQL con ejemplos también contiene los bloques de actualización y registro de migraciones.
- El login anterior y el actual usan password_verify sobre password_hash en usuarios: el cambio a Laravel no exige cambiar las contraseñas de esa versión.
- Comprobación estática del historial y código; no se probó la importación ni se inspeccionó la BD remota. La compatibilidad queda condicionada a que el servidor tenga el esquema histórico revisado, sin otras diferencias. Respaldar y probar en una copia antes de actualizar.
