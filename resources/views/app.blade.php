
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>ContentAI PYMES</title>

  <link rel="icon" href="{{ asset('assets/favicon.svg') }}" type="image/svg+xml">

  <!-- Unica entrada de estilos; cada modulo mantiene su CSS separado -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

  <div id="app"></div>

  <div
    id="toast-region"
    class="toast-region"
    aria-live="polite">
  </div>

  @php
    // Versionar todo el grafo de módulos, incluidos los controladores dinámicos.
    // Así la vista Blade nueva no se combina con JavaScript de otra versión.
    $moduleImports = [];
    foreach (\Illuminate\Support\Facades\File::allFiles(public_path('js')) as $moduleFile) {
        if ($moduleFile->getExtension() !== 'js') continue;
        $modulePath = 'js/' . str_replace('\\', '/', $moduleFile->getRelativePathname());
        $moduleUrl = asset($modulePath);
        $moduleImports[$moduleUrl] = $moduleUrl . '?v=' . substr(hash_file('sha256', $moduleFile->getPathname()), 0, 16);
    }
  @endphp
  <script type="importmap">{!! json_encode(['imports' => $moduleImports], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
  <script type="module" src="{{ $moduleImports[asset('js/app.js')] }}"></script>

</body>
</html>
