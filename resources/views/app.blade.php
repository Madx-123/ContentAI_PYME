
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

  <script type="module" src="{{ asset('js/app.js') }}"></script>

</body>
</html>
