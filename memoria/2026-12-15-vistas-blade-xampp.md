# 2026-12-15 · Vistas Blade y arranque en XAMPP

El error 500 al cargar Laravel se debía a la falta de una clave de aplicación. El registro mostraba `MissingAppKeyException`. Además, la redirección desde la raíz de XAMPP usaba una ruta de disco de Windows como parte de la URL.

- Se creó el archivo `.env` local, ignorado por Git, y se generó `APP_KEY`. Apache atiende `http://localhost/ContentAI_PYME/` en el puerto 80. Laravel se conecta a la base existente `contentaipyme` en el puerto 3307 de MySQL. El puerto 3306 corresponde a otra instancia en este equipo.
- La portada y las 19 plantillas de módulos están en `resources/views/`, servidas por rutas de Laravel. JavaScript, CSS y recursos públicos están en `public/`. Se retiraron los directorios vacíos del backend y del frontend anteriores.
- La ruta principal de XAMPP y los accesos previos por `/frontend/` e `/index.html` llevan a `public/`. Las imágenes conservan sus rutas relativas en la aplicación. La guía de FTPS indica dónde colocarlas al publicar.
- Pasaron las 9 pruebas JavaScript. En el Apache real respondieron la portada, las 19 plantillas y los archivos estáticos. Se comprobó el inicio y cierre de sesión con la cuenta demo local y la lectura de empresa, biblioteca y evaluaciones desde MySQL en el puerto 3307.

La siguiente publicación del curso sigue pendiente. Consulta el [procedimiento por FTPS](despliegue-curso.md).
