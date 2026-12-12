# ContentAI-PYME

Universidad Nacional del Santa — Escuela Profesional de Ingeniería de Sistemas e Informática. Curso: Aplicaciones Distribuidas I, Grupo 07.

Aplicación web cliente-servidor para crear y gestionar contenidos comerciales contextualizados para las MIPYME. Utiliza HTML, CSS, JavaScript, PHP nativo, PDO y MySQL/MariaDB. No requiere Laravel ni instalar dependencias de Node.js para ejecutar la aplicación.

## Requisitos

- XAMPP con Apache, PHP (8.0 o posterior, con PDO MySQL habilitado) y MySQL/MariaDB.
- Permisos para crear una base de datos y sus tablas.
- Configuración local habitual: usuario de base de datos `root`, contraseña vacía. Si se usa otra configuración, establecer `DB_USER` y `DB_PASS` en el entorno del servidor.

## Instalación (una sola vez)

1. Copiar o clonar la carpeta `ContentAI_PYME` dentro de `C:\xampp\htdocs`.
2. Abrir XAMPP e iniciar Apache y MySQL.
3. Entrar a `http://localhost/phpmyadmin/`. En el nivel del servidor (sin seleccionar una base de datos antigua), pulsar **Importar** y elegir `database/contentai_pyme.sql` (o el SQL unificado de `03_BaseDatos/` si se utiliza la entrega organizada por carpetas). Pulsar **Importar** al final.
4. Verificar que se creó la base `contentaipyme` (sin guion bajo) con 13 tablas. El mismo archivo incluye las tablas administrativas y datos ficticios; no se requiere un segundo script.
5. Abrir `http://localhost/ContentAI_PYME/frontend/` y pulsar **Ingresar**.

Si el proyecto se copió con otro nombre, ajustar el segmento `ContentAI_PYME` de la URL. Si Apache utiliza otro puerto, incluirlo en `localhost` (por ejemplo, `localhost:8080`).

## Cuenta de demostración

| Campo | Valor |
| --- | --- |
| Correo | `demo@contentai.test` |
| Contraseña | `DemoPyme2026!` |
| Rol | Administrador propietario |
| Empresa | Café La Cumbre Demo |

Inicio de sesión directo: `http://localhost/ContentAI_PYME/frontend/#/login`.

La cuenta es ficticia, de uso académico local. Su contraseña se almacena mediante bcrypt y se verifica con `password_verify()` en PHP. No usar estas credenciales en un despliegue público. Si ya se importó el script, no es necesario repetirlo; una nueva importación no restablece la contraseña ni duplica los datos demo.

## Puertos MySQL

`backend/src/Infrastructure/Database.php` prueba primero el puerto 3306 y después el 3307 si no logra conectarse a `contentaipyme`. Si ambos funcionan, se utiliza el 3306. No se requiere un archivo `.env` para la configuración habitual. En caso de querer seleccionar otro puerto, establecer `DB_PORT` explícitamente en el entorno del servidor.

El archivo SQL no configura puertos. La importación debe hacerse en la misma instancia de MySQL/MariaDB que utilizará PHP. En caso de tener dos instancias activas con la misma base, configurar el puerto explícitamente o detener la instancia que no corresponda.

## Recorrido de demostración

- Centro de control: revisar los indicadores y el contenido de ejemplo.
- Negocio: consultar el perfil empresarial, productos, servicios, públicos, marca y campaña.
- Estudio IA: seleccionar Café artesanal, público objetivo y canal, y generar contenido. El motor local Demo funciona sin una API externa.
- Biblioteca: revisar, editar y aprobar contenidos; consultar el historial de versiones.
- Evaluaciones: consultar la medición ficticia precargada o registrar otra medición de prueba.
- Mi equipo, configuración y facturación: revisar los módulos administrativos.

Los registros iniciales, el contenido precargado, la medición comercial y el comprobante son datos simulados de demostración, no resultados experimentales, publicaciones reales ni pagos reales. Las claves API externas se dejan vacías.

## Estructura del proyecto

- `frontend/`: interfaz web y lógica de presentación.
- `backend/`: API PHP, controladores, servicios, repositorios y conexión PDO.
- `database/contentai_pyme.sql`: creación de la base, las 13 tablas y datos de prueba.
- `scripts/`: pruebas y validaciones del proyecto.

## Despliegue en el servidor del curso

El código fuente se entrega mediante FTPS, conservando las carpetas `frontend/` y `backend/` en el mismo nivel. El archivo `index.html` de la raíz redirige automáticamente a `frontend/`.

Actualmente no se dispone de acceso a la base de datos del servidor del curso. Por ello, el despliegue funcional completo queda pendiente de su habilitación. La interfaz podrá visualizarse si el alojamiento permite el acceso web, pero el inicio de sesión y las operaciones que dependen de MySQL requerirán una conexión válida.

Para completar el despliegue:

1. Obtener del docente el host, puerto, nombre de la base de datos, usuario y contraseña de MySQL/MariaDB.
2. Importar el SQL unificado entregado en la carpeta `03_BaseDatos/` (o `database/contentai_pyme.sql` en la copia local). Si el alojamiento asigna una base de datos con otro nombre, seleccionarla y adaptar las instrucciones `CREATE DATABASE` y `USE` del script según los permisos disponibles.
3. Configurar la conexión en `backend/src/Infrastructure/Database.php` mediante los parámetros del servidor, sin publicar credenciales privadas.
4. Acceder a la URL del proyecto y verificar el inicio de sesión y los módulos. Para una revisión en línea, utilizar una cuenta de prueba con contraseña propia, no la contraseña demo local.

Mientras se habilita la base de datos remota, el docente puede ejecutar el proyecto completo en XAMPP siguiendo las instrucciones de instalación anteriores.

## Solución de problemas

- Si la página no abre, comprobar Apache y la ubicación de la carpeta en `htdocs`.
- Si falla el inicio de sesión, comprobar que MySQL está activo y que el script se importó en `contentaipyme`.
- Si ya existe una base antigua llamada `contentai_pyme`, no eliminarla. El script usa `contentaipyme`, sin guion bajo. No es una migración de la estructura antigua de siete tablas.
- Si el esquema existente tiene modificaciones incompatibles, realizar un respaldo y revisar las diferencias antes de importar. El script no contiene instrucciones para borrar tablas ni registros.
- No exponer XAMPP, phpMyAdmin ni la cuenta demo a Internet.
