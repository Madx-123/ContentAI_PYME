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
3. Entrar a `http://localhost/phpmyadmin/`. En el nivel del servidor (sin seleccionar una base de datos antigua), pulsar **Importar** y elegir el SQL unificado local `contentai_pyme_corregido.sql` (o `database/contentai_pyme.sql` si corresponde a la versión local). No utilizar `contentai_pyme_servidor.sql` para esta instalación. Pulsar **Importar** al final.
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
- `database/`: scripts SQL; versión local con datos de prueba y versión del servidor con las 13 tablas, sin datos demo.
- `scripts/`: pruebas y validaciones del proyecto.

## Despliegue en el servidor del curso

El sistema se encuentra desplegado en el alojamiento del curso mediante FTPS, con la conexión a MySQL configurada, según la comprobación del equipo. El archivo `index.html` de la raíz redirige automáticamente al frontend.

**Acceso web (ruta prevista):** https://aplicacionesdistribuidas.solucionesinformaticas.pe/Grupo07_ContentAI/02-Codigo_Fuente/

**Acceso para el docente:** iniciar sesión con la cuenta de revisión facilitada por el grupo por separado, o registrar una cuenta de prueba desde la aplicación. La cuenta de demostración indicada en este README corresponde a la instalación local; no está incluida en el SQL del servidor.

La base de datos asignada es `rkhklybi_contentai_pyme`. Se utiliza `contentai_pyme_servidor.sql`, que contiene las 13 tablas y sus relaciones, sin crear una base adicional ni precargar credenciales de demostración. La conexión se configura en `backend/src/Infrastructure/Database.php`. Las credenciales privadas de MySQL no se incluyen en esta documentación.

No es necesario instalar XAMPP ni importar nuevamente el SQL para revisar la aplicación en línea. Para ejecutarla localmente, utilizar la versión local del conector y el SQL unificado original, siguiendo las instrucciones anteriores.

## Solución de problemas

- Si la página no abre, comprobar Apache y la ubicación de la carpeta en `htdocs`.
- Si falla el inicio de sesión local, comprobar que MySQL está activo y que el script se importó en `contentaipyme`. En el servidor, verificar la conexión a la base asignada.
- Si ya existe una base antigua llamada `contentai_pyme`, no eliminarla. El script usa `contentaipyme`, sin guion bajo. No es una migración de la estructura antigua de siete tablas.
- Si el esquema existente tiene modificaciones incompatibles, realizar un respaldo y revisar las diferencias antes de importar. El script no contiene instrucciones para borrar tablas ni registros.
- No exponer XAMPP, phpMyAdmin ni la cuenta demo a Internet.
