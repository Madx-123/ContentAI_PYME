<?php
declare(strict_types=1);

// Exporta contenido comercial, nunca usuarios, claves ni configuración privada.
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$db = App\Infrastructure\Database::connection();
$companyId = filter_var($argv[1] ?? '1', FILTER_VALIDATE_INT);
$destination = $argv[2] ?? 'CAMBIA_POR_CORREO_DEL_PROPIETARIO';
if ($destination !== 'CAMBIA_POR_CORREO_DEL_PROPIETARIO' && !filter_var($destination, FILTER_VALIDATE_EMAIL)) {
    throw new InvalidArgumentException('El correo de destino no es válido.');
}
if (!$companyId || $companyId < 1) {
    throw new InvalidArgumentException('Indica el ID de la empresa de origen.');
}
$query = $db->prepare('SELECT * FROM posts WHERE id_empresa = ? ORDER BY id');
$query->execute([$companyId]);
$posts = $query->fetchAll(PDO::FETCH_ASSOC);
if (!$posts) {
    throw new RuntimeException('La empresa no tiene publicaciones para exportar.');
}
$literal = static fn ($value): string => $value === null ? 'NULL' : "CONVERT(X'" . bin2hex((string)$value) . "' USING utf8mb4) COLLATE utf8mb4_unicode_ci";
$sql = "-- BEGIN DEMO\n";
$sql .= "-- Cambia este correo por el del PROPIETARIO de una empresa existente.\n";
$sql .= "SET @correo_destino = '" . str_replace(["\\", "'"], ["\\\\", "''"], $destination) . "';\n";
$sql .= "SET @empresa_destino = (SELECT e.id FROM empresas e JOIN usuarios u ON u.id_usuario = e.id_usuario WHERE u.correo = @correo_destino LIMIT 1);\n";
$sql .= "START TRANSACTION;\n";
$images = 0;
foreach ($posts as $post) {
    $image = $post['imagen_url'];
    if ($image && str_starts_with($image, './assets/uploads/')) {
        $uploads = realpath(dirname(__DIR__) . '/public/assets/uploads');
        $path = realpath(dirname(__DIR__) . '/public/' . substr($image, 2));
        if (!$uploads || !$path || !str_starts_with($path, $uploads . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException('No se encuentra una imagen local dentro de uploads.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
            throw new RuntimeException('Formato de imagen local no soportado para exportación.');
        }
        $image = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
    if ($image && preg_match('#^https?://(?:localhost|127\.0\.0\.1)(?:[:/]|$)#i', $image)) {
        throw new RuntimeException('Hay una URL de imagen local que debe convertirse antes de exportar.');
    }
    if (strlen($image ?? '') > 1000000) {
        throw new RuntimeException('La imagen supera el límite de edición de la aplicación.');
    }
    if ($image) $images++;
    $post['imagen_url'] = $image;
    $fields = ['canal', 'objetivo', 'tema', 'texto', 'imagen_url', 'prompt_imagen', 'estado', 'formato', 'actualizado_en'];
    $values = array_map(static fn ($field) => $literal($post[$field]), $fields);
    // No se copian IDs locales de campañas, públicos, generaciones ni autores.
    $match = 'id_empresa = @empresa_destino AND BINARY texto = ' . $literal($post['texto'])
        . ' AND BINARY tema = ' . $literal($post['tema']) . ' AND canal = ' . $literal($post['canal'])
        . ' AND formato = ' . $literal($post['formato']);
    $sql .= "\n-- Publicación de origen " . (int)$post['id'] . "\n";
    $sql .= 'INSERT INTO posts (id_empresa, ' . implode(', ', $fields) . ') SELECT @empresa_destino, '
        . implode(', ', $values) . ' FROM DUAL WHERE @empresa_destino IS NOT NULL AND NOT EXISTS (SELECT 1 FROM posts WHERE ' . $match . ");\n";
    $sql .= "SET @nueva_publicacion = ROW_COUNT();\nSET @post_destino = LAST_INSERT_ID();\n";
    $versions = $db->prepare('SELECT numero, texto, origen, creado_en FROM versiones_post WHERE id_post = ? ORDER BY numero');
    $versions->execute([$post['id']]);
    foreach ($versions->fetchAll(PDO::FETCH_ASSOC) as $version) {
        $sql .= 'INSERT INTO versiones_post (id_post, numero, texto, origen, creado_en) SELECT @post_destino, '
            . (int)$version['numero'] . ', ' . $literal($version['texto']) . ', ' . $literal($version['origen']) . ', '
            . $literal($version['creado_en']) . " FROM DUAL WHERE @nueva_publicacion = 1;\n";
    }
}
$sql .= "COMMIT;\nSELECT IF(@empresa_destino IS NULL, 'NO SE IMPORTARON EJEMPLOS: revisa el correo y crea primero la empresa de esa cuenta.', 'Ejemplos importados; los contenidos existentes se conservan.') AS resultado_ejemplos;\n";
$header = "-- ESQUEMA + PUBLICACIONES DE EJEMPLO\n-- Revisa SET @correo_destino antes de importar: esa cuenta debe tener una empresa.\n-- Importar en phpMyAdmin; subir por FTP por sí solo no actualiza la BD.\n-- No contiene cuentas ni claves. Imágenes locales incrustadas en los posts.\n\n";
$output = dirname(__DIR__) . '/database/contentai_pyme_con_ejemplos.sql';
file_put_contents($output, $header . file_get_contents(dirname(__DIR__) . '/database/contentai_pyme.sql') . "\n\n" . $sql);
echo count($posts) . " publicaciones y {$images} imágenes exportadas a database/contentai_pyme_con_ejemplos.sql\n";
