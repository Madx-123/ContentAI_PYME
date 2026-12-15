<?php
declare(strict_types=1);

namespace App\Core\Security;

use App\Core\Http\JsonResponse;
use Illuminate\Http\UploadedFile;

final class Upload
{
    public static function image(string $name): string
    {
        $file = request()->file($name);
        if (!$file instanceof UploadedFile || !$file->isValid()) {
            JsonResponse::fail('Selecciona una imagen válida.', 422);
        }
        if ($file->getSize() > 2 * 1024 * 1024) {
            JsonResponse::fail('La imagen debe pesar como máximo 2 MB.', 422);
        }
        $types = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file->getPathname());
        if (!isset($types[$mime]) || !getimagesize($file->getPathname())) {
            JsonResponse::fail('Solo se permiten imágenes PNG, JPG o WEBP.', 422);
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $types[$mime];
        $file->move(public_path('assets/uploads'), $filename);
        return './assets/uploads/' . $filename;
    }
}
