<?php
require_once ROOT_PATH . '/models/books.model.php';

$currentUserId = getSessionUserId();

if ($currentUserId === 0) {
    header('Location: index.php?page=login');
    exit;
}

// Borrar solo se hace por POST, nunca por una visita GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?page=explorar');
    exit;
}

$bookId = (int) ($_GET['id'] ?? 0);
$book = $bookId > 0 ? getBookById($bookId) : null;

if ($book === null) {
    $errorCode = 404;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

// Solo el propietario puede suprimir su libro
if ((int) $book['user_id'] !== $currentUserId) {
    $errorCode = 403;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

// Guardamos la portada actual antes de borrar la fila
$existingCoverImage = $book['cover_image'] ?? null;

try {
    $deleted = deleteBookById($bookId, $currentUserId);
} catch (Throwable $exception) {
    $errorCode = 500;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

if (!$deleted) {
    $errorCode = 500;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

// Fila borrada: ahora sí se elimina el archivo de la portada.
// basename() garantiza que solo se toca un fichero dentro de public/uploads/.
if ($existingCoverImage !== null && $existingCoverImage !== '') {
    $coverPath = ROOT_PATH . '/public/uploads/' . basename($existingCoverImage);

    if (is_file($coverPath)) {
        unlink($coverPath);
    }
}

header('Location: index.php?page=explorar');
exit;