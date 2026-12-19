<?php

/*
|--------------------------------------------------------------------------
| ContentAI-PYME · Conexión con la Inteligencia Artificial
|--------------------------------------------------------------------------
|
| Este es el ÚNICO archivo de conexión con la IA. Los valores se leen del
| archivo .env (que no se sube a Git). Para conectar un proveedor real:
|
|   1. Abre .env en la raíz del proyecto (cópialo desde .env.example).
|   2. Completa la clave del proveedor que vayas a usar:
|        OPENAI_API_KEY=sk-...        (https://platform.openai.com/api-keys)
|        GEMINI_API_KEY=AIza...       (https://aistudio.google.com/apikey)
|   3. Opcional: AI_PROVIDER=openai | gemini | demo | auto
|   4. Si usas caché de configuración, ejecuta: php artisan config:clear
|
| Mientras no haya claves, la aplicación funciona con el motor "demo"
| (Motor Contextual PYME), que redacta con los datos reales del negocio
| sin llamar a servicios externos.
|
| Prioridad de las claves: .env  →  Configuración del administrador (BD).
|
*/

return [

    // auto: usa OpenAI si hay clave, luego Gemini y, si no, el motor demo.
    // La preferencia guardada por el administrador en Configuración tiene prioridad.
    'ai_provider' => env('AI_PROVIDER', 'auto'),

    // ---- OpenAI ---------------------------------------------------------
    'openai_api_key' => env('OPENAI_API_KEY', ''),       // PENDIENTE: credencial
    'openai_model'   => env('OPENAI_MODEL', ''),         // vacío = gpt-4.1-mini
    'openai_url'     => env('OPENAI_URL', 'https://api.openai.com/v1/chat/completions'),

    // ---- Google Gemini --------------------------------------------------
    'gemini_api_key' => env('GEMINI_API_KEY', ''),       // PENDIENTE: credencial
    'gemini_model'   => env('GEMINI_MODEL', ''),         // vacío = gemini-2.5-flash
    'gemini_url'     => env('GEMINI_URL', 'https://generativelanguage.googleapis.com/v1beta/models'),

    // ---- Red ------------------------------------------------------------
    // Segundos máximos de espera por respuesta del proveedor.
    'timeout' => (int) env('AI_TIMEOUT', 55),

];
