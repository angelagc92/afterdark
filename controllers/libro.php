<?php
require_once ROOT_PATH . '/models/books.model.php';

// Id del libro a mostrar
$bookId = $_GET['id'] ?? 0;
$book = $bookId > 0 ? getBookById($bookId) : null;

// Botón "Editar" solo para el propietario
$currentUserId = getSessionUserId();
$canEditBook = $currentUserId !== 0
    && (int) ($book['user_id'] ?? 0) === $currentUserId;

// Sin libro válido, página de error 404
if ($book === null) {
    $errorCode = 404;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

require ROOT_PATH . '/views/pages/libro.php';