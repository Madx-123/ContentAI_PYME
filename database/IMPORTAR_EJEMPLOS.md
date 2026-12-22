# Compartir publicaciones de prueba

`contentai_pyme_con_ejemplos.sql` contiene el esquema y una copia de las publicaciones locales, con sus estados e historial de versiones. Las fotografías locales se incrustan como data URI: no necesitas subirlas por separado.

1. Haz un respaldo de la base del servidor.
2. La cuenta destinataria debe estar registrada y haber creado su empresa desde la aplicación.
3. La entrega actual tiene `SET @correo_destino = 'demo@contentai.test'`. Para otra cuenta, cambia ese correo. No hace falta incluir su contraseña en el SQL.
4. Selecciona la base del servidor en phpMyAdmin e importa el SQL. Subirlo por FTP no ejecuta sus sentencias. No dejes la exportación en una carpeta pública del hosting.
5. Inicia sesión con la cuenta destinataria y abre Biblioteca. Los miembros de esa empresa también podrán ver el contenido según sus permisos; cuentas de otras empresas requieren su propia importación.

Si el correo no corresponde al propietario de una empresa existente, no se insertan ejemplos y el resultado final lo indica. Se conservan los contenidos existentes. Reimportar el mismo archivo omite publicaciones con el mismo texto, tema, canal y formato; si después editas esos campos, una nueva importación puede crear otra copia.

No se exportan usuarios, contraseñas, claves API, facturas ni registros de solicitudes de IA. Los vínculos a campañas, catálogo, públicos y generaciones locales se omiten para evitar asociar IDs de otra base. El contenido mantiene texto, imagen, prompt visual, formato, canal, objetivo, tema, estado y versiones, sin identidad del autor original. Las imágenes remotas, si las hubiera, conservan su URL y dependen de ese servicio.

Para actualizar el archivo después de guardar nuevos contenidos de la empresa local 1:

```powershell
C:\xampp\php\php.exe scripts/export-demo.php 1 demo@contentai.test
```

El primer argumento es el ID de la empresa de origen y el segundo, el correo de destino. Si omites el correo, el exportador coloca un marcador para completarlo antes de importar. El esquema base `contentai_pyme.sql` sigue disponible para instalaciones sin ejemplos.

En una base nueva, la primera importación crea las tablas pero no puede asignar ejemplos todavía. Después de desplegar la aplicación, registra la cuenta de destino y crea su empresa. Importa nuevamente el mismo archivo para cargar los ejemplos. El SQL no crea ni elimina bases de datos; el administrador debe crear o seleccionar la base asignada antes de importarlo.

Comprobación aislada con tablas temporales (requiere MySQL local configurado):

```powershell
C:\xampp\php\php.exe scripts/export-demo.test.php
```
