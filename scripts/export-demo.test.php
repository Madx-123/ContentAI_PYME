<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$db = App\Infrastructure\Database::connection();
$db->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
// Tablas temporales con nombres propios: desaparecen al cerrar PHP y no modifican las reales.
$db->exec('CREATE TEMPORARY TABLE demo_export_posts LIKE posts');
$db->exec('CREATE TEMPORARY TABLE demo_export_versiones_post LIKE versiones_post');
$db->exec('CREATE TEMPORARY TABLE demo_export_usuarios (id_usuario INT, correo VARCHAR(190)) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
$db->exec('CREATE TEMPORARY TABLE demo_export_empresas (id INT, id_usuario INT)');
$db->exec("INSERT INTO demo_export_usuarios VALUES (9001, 'export-test@example.invalid')");
$db->exec('INSERT INTO demo_export_empresas VALUES (9002, 9001)');
$file = file_get_contents(dirname(__DIR__) . '/database/contentai_pyme_con_ejemplos.sql');
$offset = strpos($file, '-- BEGIN DEMO');
if ($offset === false) throw new RuntimeException('Falta el bloque de ejemplos.');
$data = substr($file, $offset);
$data = preg_replace('/\b(posts|versiones_post|usuarios|empresas)\b/', 'demo_export_$1', $data);
$run = static function (string $sql) use ($db): void {
    foreach (preg_split('/;\s*\n/', $sql) as $statement) {
        if (!trim($statement)) continue;
        $q = $db->prepare($statement);
        $q->execute();
        $q->closeCursor();
    }
};
$expect = static function (bool $condition, string $message): void {
    if (!$condition) throw new RuntimeException($message);
};
$run($data);
$expect((int)$db->query('SELECT COUNT(*) FROM demo_export_posts')->fetchColumn() === 0, 'No debe importar sin cuenta destino.');
$data = preg_replace("/^SET @correo_destino = .*;$/m", "SET @correo_destino = 'export-test@example.invalid';", $data);
$run($data);
$firstPosts = $db->query('SELECT * FROM demo_export_posts ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$firstVersions = $db->query('SELECT * FROM demo_export_versiones_post ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$expect(count($firstPosts) > 0, 'No se importaron publicaciones.');
$expect(count($firstVersions) > 0, 'No se importaron versiones.');
foreach ($firstPosts as $post) {
    $expect((int)$post['id_empresa'] === 9002, 'Empresa destino incorrecta.');
    if (str_starts_with($post['imagen_url'] ?? '', 'data:image/')) {
        [, $encoded] = explode(',', $post['imagen_url'], 2);
        $bytes = base64_decode($encoded, true);
        $expect($bytes !== false && getimagesizefromstring($bytes) !== false, 'Imagen incrustada inválida.');
    }
}
$run($data);
$expect($firstPosts === $db->query('SELECT * FROM demo_export_posts ORDER BY id')->fetchAll(PDO::FETCH_ASSOC), 'La reimportación cambió o duplicó contenidos.');
$expect($firstVersions === $db->query('SELECT * FROM demo_export_versiones_post ORDER BY id')->fetchAll(PDO::FETCH_ASSOC), 'La reimportación cambió o duplicó versiones.');
echo "OK: destino inexistente, asignación de empresa, imágenes y reimportación sin duplicados. Tablas reales intactas.\n";
