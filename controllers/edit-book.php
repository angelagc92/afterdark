<?php
require_once ROOT_PATH . '/models/books.model.php';
require_once ROOT_PATH . '/models/genres.model.php';
require_once ROOT_PATH . '/controllers/book-input.php';
require_once ROOT_PATH . '/controllers/book-upload.php';

$currentUserId = getSessionUserId();

if ($currentUserId === 0) {
    header('Location: index.php?page=login');
    exit;
}

$bookId = (int) ($_GET['id'] ?? 0);
$book = $bookId > 0 ? getBookById($bookId) : null;

if ($book === null) {
    $errorCode = 404;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

if ((int) $book['user_id'] !== $currentUserId) {
    $errorCode = 403;
    require ROOT_PATH . '/controllers/error.php';
    exit;
}

$genres = getAllGenres();
$existingCoverImage = $book['cover_image'] ?? null;

$bookValues = [
    'title'            => $book['title'],
    'author'           => $book['author'],
    'description'      => $book['description'] ?? '',
    'publication_year' => $book['publication_year'] ?? '',
    'genre_id'         => $book['genre_id'] !== null ? (int) $book['genre_id'] : null,
    'cover_image'      => $existingCoverImage,
];

$errors = [];
$formAction = 'index.php?page=editar-libro&id=' . $bookId;
$submitLabel = 'Guardar cambios';
$backUrl = 'index.php?page=libro&id=' . $bookId;
$backLabel = 'Volver a la ficha';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title             = trim((string) ($_POST['title'] ?? ''));
    $author            = trim((string) ($_POST['author'] ?? ''));
    $description       = trim((string) ($_POST['description'] ?? ''));
    $publicationYearIn = trim((string) ($_POST['publication_year'] ?? ''));
    $genreInput        = trim((string) ($_POST['genre_id'] ?? ''));
    $genreId           = $genreInput === '' ? null : (int) $genreInput;

    $bookValues = [
        'title'            => $title,
        'author'           => $author,
        'description'      => $description,
        'publication_year' => $publicationYearIn,
        'genre_id'         => $genreId,
        'cover_image'      => $existingCoverImage,
    ];

    $errors = checkBookInput($title, $author, $description, $publicationYearIn, $genreId);

    if (!$errors) {
        $descriptionValue = $description === '' ? null : $description;
        $publicationYear  = $publicationYearIn === '' ? null : (int) $publicationYearIn;

        $coverFile   = $_FILES['cover'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $coverUpload = saveBookCoverUpload($coverFile);

        if ($coverUpload['error'] !== null) {
            $errors[] = $coverUpload['error'];
        } else {
            // Sin imagen nueva se conserva la actual; con imagen nueva, la nueva
            $coverImage = $coverUpload['path'] ?? $existingCoverImage;

            try {
                $updated = updateBookById(
                    $bookId,
                    $currentUserId,
                    $title,
                    $author,
                    $descriptionValue,
                    $coverImage,
                    $publicationYear,
                    $genreId
                );

                if (!$updated) {
                    throw new RuntimeException('La actualización no se ha completado.');
                }

                // Portada antigua sustituida: se borra el fichero anterior
                if ($coverUpload['path'] !== null && $existingCoverImage !== null && $existingCoverImage !== $coverImage) {
                    $oldCoverPath = ROOT_PATH . '/public/' . ltrim($existingCoverImage, '/');

                    if (is_file($oldCoverPath)) {
                        unlink($oldCoverPath);
                    }
                }

                header('Location: index.php?page=libro&id=' . $bookId);
                exit;
            } catch (Throwable $exception) {
                // Si falla la BD, no dejes la imagen nueva huérfana
                if ($coverUpload['path'] !== null) {
                    $newCoverPath = ROOT_PATH . '/public/' . $coverUpload['path'];

                    if (is_file($newCoverPath)) {
                        unlink($newCoverPath);
                    }
                }

                $errors[] = 'No se ha podido guardar el libro. Inténtalo de nuevo.';
            }
        }
    }
}

require ROOT_PATH . '/views/pages/edit-book.php';