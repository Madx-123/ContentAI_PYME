# Gemini: fallo temporal al primer intento — 2026-12-23

## Diagnóstico

- El usuario reporta error inicial y éxito al reintentar, y pregunta si se debe al tiempo de respuesta.
- Se revisaron proveedor, configuración y últimas 500 líneas de logs locales. Apache registra el 23 de diciembre a las 10:16:45 una respuesta Gemini HTTP 503 UNAVAILABLE por alta demanda. No es evidencia de timeout para esa solicitud; no se confirmó que sea exactamente el clic referido por el usuario.
- La implementación tenía 10 segundos para conectar, 55 de tiempo total por defecto y ningún reintento. El mensaje genérico sugería revisar clave/modelo incluso ante saturación.

## Cambios

- Un reintento automático tras un segundo para HTTP 500/502/503/504, siempre que queden más de dos segundos de presupuesto. Los dos intentos comparten AI_TIMEOUT.
- No se repiten errores de permisos, modelo, cuota ni fallos de transporte/timeout. Un timeout podría corresponder a una generación procesada por el proveedor.
- Mensajes distintos para saturación temporal y tiempo de espera agotado.
- Log técnico reducido a código HTTP, errno de cURL, intento y duración; no guarda cuerpo, claves ni prompts.
- Sin cambios de credenciales, modelo, BD ni llamadas reales al proveedor.

## Comprobaciones

- php scripts/gemini-provider.test.php: transporte simulado; éxito directo, 503 seguido de éxito, límite de un reintento, presupuesto no reiniciado, consumo de respuesta válida, errores 401/403/404/429 y timeout sin reintento.
- Sintaxis PHP válida y git diff --check sin errores de espacios.

## Pendientes

- Verificar generación real desde el Estudio tras recargar. El reintento reduce la intervención manual, pero no garantiza disponibilidad cuando Gemini sigue saturado.
