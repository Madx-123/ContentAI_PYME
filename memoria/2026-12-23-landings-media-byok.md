# Landings estructuradas, fotos reales e integración BYOK — 2026-12-23

## Cambios y decisiones

- **Landing pages con JSON estructurado y 3 plantillas (`@container`):**
  - `ContextBuilderService.php` ahora pide salida JSON estricta para `format = 'landing'` y `format = 'short'`.
  - `DemoProvider.php` genera el mismo JSON estructurado con los 6 pilares reales de la empresa para `landing` y `short`.
  - `public/js/modules/creator/previews.js` añade `parseLandingJson()` (soporta JSON directo y bloques ```` ```json ````) y tres plantillas visuales (`modern`, `editorial`, `corporate`) con hero, problema/solución, beneficios en tarjetas, pasos, testimonios, FAQ desplegable (`<details>`), bloque de cierre y color de acento personalizable. Mantiene escape XSS y respaldo al parser Markdown anterior.
  - `public/css/modules/studio/styles.css` añade `container-type: inline-size` (`landing-stage`) para adaptar las columnas al ancho real del panel al arrastrar el divisor.
- **Fotos reales (Pexels / Unsplash) e imagen IA (OpenAI BYOK):**
  - Nuevo `app/Modules/Generacion/MediaService.php` con `searchPhotos()` y `generateImage()` y rutas `POST /api/media/buscar` y `POST /api/media/generar-imagen` en `routes/web.php`.
  - Claves opcionales en `config/contentai.php` (`PEXELS_API_KEY`, `UNSPLASH_API_KEY`, `OPENAI_IMAGE_MODEL`) y migración no destructiva `database/migrations/2026_12_23_000000_add_media_keys_to_configuraciones_empresa.php`.
  - `AdminRepository.php` detecta si existen las columnas de media antes de guardar para no romper instalaciones pendientes de migración.
  - `configuracion.blade.php` y `AdminController.js` permiten guardar claves de Pexels/Unsplash junto con OpenAI y Gemini.
  - `creator.blade.php` y `CreatorController.js` añaden selector de plantilla/color de landing, buscador de fotos con miniaturas seleccionables y botón **Generar imagen IA** (guarda PNG en `public/assets/uploads/` cuando hay clave OpenAI; si no, avisa sin fallar).
- **Reels / Mini Shorts con IA (BYOK):**
  - `ShortStudio.js` llama a `POST /api/generar` con `format: 'short'` para crear el guion de 3 escenas con el proveedor activo del cliente (OpenAI/Gemini o Motor Contextual), autocompleta palabras clave de búsqueda y dibuja la imagen activa como fondo en el canvas vertical.

## Comprobaciones

- `php -l` sin errores en los 9 archivos PHP modificados o creados.
- `npm.cmd run check`: 32 archivos JavaScript con sintaxis válida.
- `npm.cmd test`: 12/12 pruebas aprobadas (incluye nueva prueba de JSON de landing, temas, FAQ y escape XSS).
- `git diff --check`: sin errores de espacios.
- `php artisan view:clear`: vistas compiladas limpiadas.

## Ajuste: Pexels y Unsplash solo por `.env` (sin cambios de BD)

- A petición del usuario, se eliminó la migración `database/migrations/2026_12_23_000000_add_media_keys_to_configuraciones_empresa.php` y se retiró el guardado de `pexels_api_key` / `unsplash_api_key` en BD (`AdminRepository.php`, `AdminService.php`, `configuracion.blade.php`, `AdminController.js`).
- `MediaService.php` lee `PEXELS_API_KEY` y `UNSPLASH_API_KEY` únicamente desde configuración global (`.env`), sin requerir columnas adicionales en MySQL. `OPENAI_API_KEY` sigue admitiendo `.env` o clave BYOK del cliente.
- En el `.env` local (ignorado por Git) se añadió `UNSPLASH_API_KEY` (sin registrar su valor en Git ni en memoria).
- En `configuracion.blade.php` se mantiene una tarjeta informativa con el estado de detección de las claves globales en `.env`.
- Pendiente: rotar la clave de Unsplash antes de producción porque fue compartida en una captura de pantalla, y verificar búsqueda de fotos reales en navegador tras recargar (`Ctrl + F5`).
