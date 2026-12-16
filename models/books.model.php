<?php
require_once ROOT_PATH . '/config/database.php';

// Devuelve todos los libros, ordenados alfabéticamente por título
function getAllBooks(): array
{
    $stmt = db()->prepare(
        'SELECT id, user_id, title, author, description, cover_image
         FROM books
         ORDER BY title ASC'
    );
    $stmt->execute();

    return $stmt->fetchAll();
}

// Devuelve los $limit libros más recientes (por fecha de creación)
function getLatestBooks(int $limit = 5): array
{
    // Limitar el valor evita valores absurdos (0 o negativos, o miles de filas)
    $limit = max(1, min($limit, 100));

    $stmt = db()->prepare(
        'SELECT id, user_id, title, author, description, cover_image
         FROM books
         ORDER BY created_at DESC, id DESC
         LIMIT :limit'
    );
    // Con prepares nativos hay que enlazar el LIMIT como entero, no como texto
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

// Obtener el número total de libros
function countBooks(): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM books');
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}   

// Obtener libros de una pagina específica (paginación)
function getPaginatedBooks(int $limit, int $offset, string $orderBy = 'date-desc'): array
{
    // Limitar el valor evita valores absurdos (0 o negativos, o miles de filas)
    $limit = max(1, min($limit, 100));
    $offset = max(0, $offset);

    switch ($orderBy) {
        case 'title-asc':
            $orderSql = 'title ASC, id ASC';
            break;
        case 'title-desc':
            $orderSql = 'title DESC, id ASC';
            break;
        case 'date-asc':
            $orderSql = 'publication_year ASC, title ASC, id ASC';
            break;
        case 'date-desc':
            $orderSql = 'publication_year DESC, title ASC, id ASC';
            break;
        default:
            $orderSql = 'publication_year DESC, title ASC, id ASC';
            break;
    }

    $stmt = db()->prepare(
        "SELECT id, user_id, title, author, description, cover_image
         FROM books
         ORDER BY {$orderSql}
         LIMIT :limit OFFSET :offset"
    );
    
    // Con prepares nativos hay que enlazar el LIMIT y OFFSET como enteros, no como texto
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();

    return $stmt->fetchAll();
}

// Devuelve un libro por su id, o null si no existe
function getBookById(int $id): ?array
{
    $stmt = db()->prepare(
        'SELECT
            b.id,
            b.user_id,
            b.title,
            b.author,
            b.description,
            b.cover_image,
            b.publication_year,
            b.genre_id,
            g.name AS genre_name
        FROM books b
        LEFT JOIN genres g ON g.id = b.genre_id
        WHERE b.id = :id
        LIMIT 1'
    );
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch() ?: null;
}

// Inserta un libro nuevo y devuelve su id
function insertNewBook(
    int $userId,
    string $title,
    string $author,
    ?string $description,
    ?string $coverImage,
    ?int $publicationYear,
    ?int $genreId
): int {
    $stmt = db()->prepare(
        'INSERT INTO books
            (user_id, title, author, description, cover_image, publication_year, genre_id)
         VALUES
            (:user_id, :title, :author, :description, :cover_image, :publication_year, :genre_id)'
    );

    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':title', $title, PDO::PARAM_STR);
    $stmt->bindValue(':author', $author, PDO::PARAM_STR);

    // Si el valor es null, se enlaza como NULL; si no, como texto
    $stmt->bindValue(
        ':description',
        $description,
        $description === null ? PDO::PARAM_NULL : PDO::PARAM_STR
    );

    $stmt->bindValue(
        ':cover_image',
        $coverImage,
        $coverImage === null ? PDO::PARAM_NULL : PDO::PARAM_STR
    );

    // Año y género son enteros o null
    $stmt->bindValue(
        ':publication_year',
        $publicationYear,
        $publicationYear === null ? PDO::PARAM_NULL : PDO::PARAM_INT
    );

    $stmt->bindValue(
        ':genre_id',
        $genreId,
        $genreId === null ? PDO::PARAM_NULL : PDO::PARAM_INT
    );

    $stmt->execute();

    return (int) db()->lastInsertId();
}

// Actualiza un libro solo si pertenece al usuario indicado
function updateBookById(
    int $bookId,
    int $userId,
    string $title,
    string $author,
    ?string $description,
    ?string $coverImage,
    ?int $publicationYear,
    ?int $genreId
): bool {
    $stmt = db()->prepare(
        'UPDATE books
         SET
            title = :title,
            author = :author,
            description = :description,
            cover_image = :cover_image,
            publication_year = :publication_year,
            genre_id = :genre_id
         WHERE id = :book_id
           AND user_id = :user_id'
    );

    $stmt->bindValue(':title', $title, PDO::PARAM_STR);
    $stmt->bindValue(':author', $author, PDO::PARAM_STR);

    $stmt->bindValue(
        ':description',
        $description,
        $description === null ? PDO::PARAM_NULL : PDO::PARAM_STR
    );

    $stmt->bindValue(
        ':cover_image',
        $coverImage,
        $coverImage === null ? PDO::PARAM_NULL : PDO::PARAM_STR
    );

    $stmt->bindValue(
        ':publication_year',
        $publicationYear,
        $publicationYear === null ? PDO::PARAM_NULL : PDO::PARAM_INT
    );

    $stmt->bindValue(
        ':genre_id',
        $genreId,
        $genreId === null ? PDO::PARAM_NULL : PDO::PARAM_INT
    );

    $stmt->bindValue(':book_id', $bookId, PDO::PARAM_INT);
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

    return $stmt->execute();
}

// Elimina un libro solo si pertenece al usuario indicado
function deleteBookById(int $bookId, int $userId): bool
{
    $stmt = db()->prepare(
        'DELETE FROM books
         WHERE id = :book_id
           AND user_id = :user_id'
    );

    $stmt->bindValue(':book_id', $bookId, PDO::PARAM_INT);
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);

    return $stmt->execute();
}