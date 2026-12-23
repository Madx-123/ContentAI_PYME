# Previsualización de landing page — 2026-12-23

## Cambios y decisiones

- La opción Landing page ya existía en el selector del Estudio, pero usaba una vista web básica. Ahora tiene cabecera, titular, subtítulo, llamada a la acción, imagen opcional, secciones y pie propios.
- El renderizador interpreta los encabezados y campos del formato de landing del motor demo; también conserva texto libre. Escapa el contenido y valida las imágenes mediante safeImage.
- Se muestra una landing vacía al seleccionar el formato, en lugar de una vista vacía de red social.
- La Biblioteca usa previewForFormat al abrir y editar una publicación: conserva el formato landing y también los demás formatos especializados.
- Los estilos compartidos se adaptan al ancho disponible. La vista identifica su carácter de previsualización y el botón está desactivado; no se implementó publicación web ni recepción de formularios.
- No hay cambios de BD, credenciales ni llamadas a proveedores de IA.

## Comprobaciones

- npm.cmd run check: 32 archivos JavaScript con sintaxis válida.
- npm.cmd test: 11 pruebas aprobadas, incluidas interpretación del contenido de landing, vista vacía y escape de HTML/rechazo de URL de script.
- git diff --check: sin errores de espacios. PowerShell bloqueó npm.ps1; se usó npm.cmd sin cambiar políticas del sistema.

## Pendientes

- Verificación visual en navegador del Estudio y del modal de Biblioteca, en escritorio y móvil. No se realizó durante este avance.
- Publicación de una landing independiente y formularios reales quedan fuera de esta previsualización.

## Apartado propio en Herramientas

- A petición del usuario, Landing page pasa del selector de formatos de Textos a un botón propio en Herramientas del Estudio IA.
- El apartado reúne contexto, solicitud, imagen, editor y acciones de guardado, con la previsualización a la derecha. Al terminar de generar permanece en Landing page.
- Las nuevas solicitudes y publicaciones de landing usan el canal Web; se oculta el selector de redes sociales. Al volver a Textos se recupera el formato de texto anterior (Publicación por defecto).
- Se reutiliza el contenido activo del Estudio; no se crean borradores independientes por herramienta.
- Comprobación posterior: 32 archivos JavaScript con sintaxis válida, 11 pruebas aprobadas y git diff --check correcto. Pendiente revisión visual en navegador.

## Verificación del clic y actualización de módulos

- El usuario informa que el botón Landing page no abre el estudio. Se probó en Chromium contra Apache local con API simulada: el código actual abre la herramienta, muestra editor/vista previa, genera, permanece en Landing y permite volver a Textos y abrir en móvil. No se reprodujo el fallo con una sesión nueva.
- Se detectó que las vistas se solicitan con no-store, mientras los módulos JavaScript usaban URLs sin versión; una sesión con código anterior puede mostrar el nuevo botón sin reconocer la herramienta. Es una causa posible, no confirmada en la sesión del usuario.
- app.blade.php ahora genera un import map con versiones derivadas del contenido para todos los módulos y la entrada. Así se actualizan también los imports dinámicos y se mantiene una sola instancia de app.js. Requiere recargar la página abierta.
- Se limpiaron las vistas compiladas de Laravel.
- scripts/landing-studio.browser.py prueba el flujo con API interceptada, sin credenciales ni cambios de BD. También comprueba que el controlador se solicita con versión y app.js se carga una sola vez.
- Playwright 1.51 se instaló en una carpeta temporal con autorización por bloqueo de red; usa Chromium ya instalado. No se añadió como dependencia del proyecto.
- Verificación posterior: prueba de navegador aprobada a 1440 y 390 px, sin errores JavaScript; npm.cmd run check y las 11 pruebas existentes aprobadas; git diff --check correcto. No se llamó a Gemini.

## Vista ampliada y ancho manual

- Se añaden controles exclusivos para la previsualización de landing: ancho numérico en píxeles, barra de ajuste de 320 a 1920 px, ajustar al panel y ampliar vista.
- Ampliar abre un diálogo modal que reutiliza el mismo contenido. Cerrar o pulsar Escape devuelve el panel a su lugar y mantiene el ancho seleccionado. No se duplica el editor ni se pierde contenido.
- Los anchos mayores que el espacio disponible tienen desplazamiento horizontal; no se reduce la imagen para simular un ancho distinto. Ajustar al panel elimina el ancho fijo.
- scripts/landing-studio.browser.py comprueba ancho real de 1100 y 375 px, límite de 1920 px, cierre con Escape, ajuste al panel, apertura móvil a 1200 px con scroll y cierre por botón. La prueba con API simulada pasó en Chromium, sin tocar BD ni llamar a Gemini.

## Divisor arrastrable en lugar de controles fijos

- Se eliminaron de `resources/views/modules/creator/creator.blade.php` la barra de controles de ancho (`Ancho (px)`, slider, `Ajustar al panel` y `Ampliar vista`) y el diálogo `#landing-preview-dialog`.
- Se retiraron el estado `landingPreviewWidth`, `applyLandingPreviewWidth`, `setLandingPreviewWidth` y los listeners del diálogo en `public/js/modules/creator/CreatorController.js`, además de las reglas `.st-landing-controls` y `.st-landing-dialog` en `public/css/modules/studio/styles.css`.
- `#live-preview.st-landing-viewport > .st-landing` ocupa ahora el 100 % del ancho disponible del panel derecho sin `max-height: 70vh` interno ni scroll doble.
- Se añadió `#studio-splitter` (`role="separator"`, `aria-orientation="vertical"`, `tabindex="0"`) entre `.st-left` y `.st-right` dentro de `#studio-split`. Permite arrastrar con `pointer` para ampliar o reducir la vista previa en escritorio (`>= 1081px`), limita ambos paneles a un mínimo de `320px`, soporta teclado (`ArrowLeft`/`ArrowRight`, `Shift`, `Home`, `End`, `Enter`), restablece con doble clic, guarda la preferencia en `localStorage` (`contentai.studio.previewWidth`) y se oculta en móvil/tablet (`<= 1080px`).
- Se actualizó `scripts/landing-studio.browser.py` para comprobar la eliminación de los controles antiguos y el comportamiento de arrastre/teclado/doble clic del divisor.
- Comprobaciones: `npm.cmd run check` (32 archivos JS válidos), `npm.cmd test` (11 pruebas aprobadas), `git diff --check` correcto, `php artisan view:clear` ejecutado y búsqueda sin referencias residuales.
- Pendiente: ejecutar `scripts/landing-studio.browser.py` y revisión visual en navegador (Playwright no está instalado en el Python global actual). Recargar con `Ctrl + F5` porque `css/app.css` no lleva versión en URL.
