<?php
require_once ROOT_PATH . '/models/genres.model.php';

// Comprobaciones comunes al crear y editar un libro
function checkBookInput(
    string $title,
    string $author,
    string $description,
    string $publicationYear,
    ?int $genreId
): array {
    $errors = [];

    if ($title === '') {
        $errors[] = 'El título es obligatorio.';
    } elseif (mb_strlen($title) > 255) {
        $errors[] = 'El título no puede tener más de 255 caracteres.';
    }

    if ($author === '') {
        $errors[] = 'El autor es obligatorio.';
    } elseif (mb_strlen($author) > 255) {
        $errors[] = 'El autor no puede tener más de 255 caracteres.';
    }

    if (mb_strlen($description) > 5000) {
        $errors[] = 'La descripción no puede tener más de 5000 caracteres.';
    }

    if ($publicationYear !== '') {
        $year = filter_var($publicationYear, FILTER_VALIDATE_INT);

        if ($year === false || $year < 0 || $year > (int) date('Y')) {
            $errors[] = 'El año de publicación no es válido.';
        }
    }

    if ($genreId !== null && !genreExistsById($genreId)) {
        $errors[] = 'El género seleccionado no existe.';
    }

    return $errors;
}