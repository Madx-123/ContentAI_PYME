<?php
declare(strict_types=1);
namespace App\Core\Security;
use App\Core\Http\JsonResponse;

final class Upload
{
    public static function image(string $name): string
    {
        $file = $_FILES[$name] ?? null;
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) JsonResponse::fail('Selecciona una imagen válida.', 422);
        if ((int)($file['size'] ?? 0) > 2 * 1024 * 1024) JsonResponse::fail('La imagen debe pesar como máximo 2 MB.', 422);
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $types = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
        if (!isset($types[$mime]) || !getimagesize($file['tmp_name'])) JsonResponse::fail('Solo se permiten imágenes PNG, JPG o WEBP.', 422);
        $folder = dirname(__DIR__, 4) . '/frontend/assets/uploads';
        if (!is_dir($folder) && !mkdir($folder, 0755, true) && !is_dir($folder)) JsonResponse::fail('No se puede crear la carpeta de imágenes.', 500);
        $filename = bin2hex(random_bytes(16)) . '.' . $types[$mime];
        if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $filename)) JsonResponse::fail('No se pudo guardar la imagen.', 500);
        return './assets/uploads/' . $filename;
    }
}
