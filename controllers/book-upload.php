<?php
// Valida una portada subida y, si es correcta, la guarda en public/uploads.
// Devuelve ['path' => ?string, 'error' => ?string]
function saveBookCoverUpload(array $file): array
{
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;

    // No se ha subido ningún archivo: en crear será null,
    // y en editar significará conservar la portada actual
    if ($error === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }

    if ($error !== UPLOAD_ERR_OK) {
        return ['path' => null, 'error' => 'No se ha podido subir la portada.'];
    }

    $tmpName = $file['tmp_name'] ?? '';

    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return ['path' => null, 'error' => 'No se ha podido subir la portada.'];
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['path' => null, 'error' => 'La portada no puede superar los 2 MB.'];
    }

    $imageInfo = getimagesize($tmpName);

    $extensionByMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if ($imageInfo === false || !isset($extensionByMime[$imageInfo['mime']])) {
        return ['path' => null, 'error' => 'La portada debe ser una imagen JPG, PNG o WebP.'];
    }

    // Nombre aleatorio propio: nunca se confía en el nombre original del usuario
    $fileName = bin2hex(random_bytes(16)) . '.' . $extensionByMime[$imageInfo['mime']];
    $destination = ROOT_PATH . '/public/uploads/' . $fileName;

    if (!move_uploaded_file($tmpName, $destination)) {
        return ['path' => null, 'error' => 'No se ha podido guardar la portada.'];
    }

    // En BD se guarda la ruta relativa a public/, como en tus libros actuales
    return ['path' => 'uploads/' . $fileName, 'error' => null];
}