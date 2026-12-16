<?php
require_once ROOT_PATH . '/models/books.model.php';
require_once ROOT_PATH . '/models/genres.model.php';
require_once ROOT_PATH . '/controllers/book-input.php';
require_once ROOT_PATH . '/controllers/book-upload.php';

// Solo puede crear libros un usuario con sesión iniciada
$currentUserId = getSessionUserId();

if ($currentUserId === 0) {
    header('Location: index.php?page=login');
    exit;
}

// Datos para rellenar los géneros del formulario
$genres = getAllGenres();

// Valores iniciales del formulario
$bookValues = [
    'title'            => '',
    'author'           => '',
    'description'      => '',
    'publication_year' => '',
    'genre_id'         => null,
    'cover_image'      => null,
];

$errors = [];

// Variables que usará el formulario compartido
$formAction = 'index.php?page=anadir-libro';
$submitLabel = 'Crear libro';
$backUrl = 'index.php?page=explorar';
$backLabel = 'Explorar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title             = trim((string) ($_POST['title'] ?? ''));
    $author            = trim((string) ($_POST['author'] ?? ''));
    $description       = trim((string) ($_POST['description'] ?? ''));
    $publicationYearIn = trim((string) ($_POST['publication_year'] ?? ''));
    $genreInput        = trim((string) ($_POST['genre_id'] ?? ''));
    $genreId           = $genreInput === '' ? null : (int) $genreInput;

    // Guardamos lo enviado para repoblar el formulario si hay errores
    $bookValues = [
        'title'            => $title,
        'author'           => $author,
        'description'      => $description,
        'publication_year' => $publicationYearIn,
        'genre_id'         => $genreId,
        'cover_image'      => null,
    ];

    $errors = checkBookInput(
        $title,
        $author,
        $description,
        $publicationYearIn,
        $genreId
    );

    // Solo si los datos de texto son válidos pasamos a la portada.
    // Así, si hay errores de texto, no se mueve ningún archivo.
    if (!$errors) {
        $descriptionValue = $description === '' ? null : $description;
        $publicationYear  = $publicationYearIn === '' ? null : (int) $publicationYearIn;

        $coverFile   = $_FILES['cover'] ?? ['error' => UPLOAD_ERR_NO_FILE];
        $coverUpload = saveBookCoverUpload($coverFile);

        if ($coverUpload['error'] !== null) {
            $errors[] = $coverUpload['error'];
        } else {
            $coverImage = $coverUpload['path'];

            try {
                $newBookId = insertNewBook(
                    $currentUserId,
                    $title,
                    $author,
                    $descriptionValue,
                    $coverImage,
                    $publicationYear,
                    $genreId
                );

                header('Location: index.php?page=libro&id=' . $newBookId);
                exit;
            } catch (Throwable $exception) {
                // Si la BD falla después de mover el archivo, no dejes huérfanos
                if ($coverImage !== null) {
                    $uploadedPath = ROOT_PATH . '/public/' . $coverImage;

                    if (is_file($uploadedPath)) {
                        unlink($uploadedPath);
                    }
                }

                $errors[] = 'No se ha podido guardar el libro. Inténtalo de nuevo.';
            }
        }
    }
}

require ROOT_PATH . '/views/pages/add-book.php';